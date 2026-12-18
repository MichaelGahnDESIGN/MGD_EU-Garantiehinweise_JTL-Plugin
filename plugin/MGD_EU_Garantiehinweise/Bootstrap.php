<?php declare(strict_types=1);

namespace Plugin\MGD_EU_Garantiehinweise;

use JTL\Events\Dispatcher;
use JTL\Plugin\Bootstrapper;
use JTL\Session\Frontend;
use JTL\Shop;
use JTL\Smarty\JTLSmarty;
use Plugin\MGD_EU_Garantiehinweise\Admin\KitBridge;
use Plugin\MGD_EU_Garantiehinweise\Assets\AssetIntegrityService;
use Plugin\MGD_EU_Garantiehinweise\Frontend\AssetPlacementService;
use Plugin\MGD_EU_Garantiehinweise\Frontend\DocumentPlacementService;
use Plugin\MGD_EU_Garantiehinweise\Frontend\HtmlRenderer;
use Plugin\MGD_EU_Garantiehinweise\Garan\GaranAttributeReader;
use Plugin\MGD_EU_Garantiehinweise\Garan\GaranEligibilityService;
use Plugin\MGD_EU_Garantiehinweise\Garan\GaranLabelFiller;
use Plugin\MGD_EU_Garantiehinweise\Kit\Platform\Jtl\JtlKit;
use Plugin\MGD_EU_Garantiehinweise\Kit\Platform\Jtl\Setup;
use Plugin\MGD_EU_Garantiehinweise\Language\LanguageService;
use Plugin\MGD_EU_Garantiehinweise\Mail\OrderConfirmationNotice;
use JTL\Mail\Mail\MailInterface;
use PHPMailer\PHPMailer\PHPMailer;

/**
 * Zentraler Einstiegspunkt des Plugins.
 *
 * Der Bootstrap verbindet ausschließlich JTL mit den kleinen Fachdiensten.
 * Darstellung, Validierung und Platzierung bleiben separat testbar.
 */
final class Bootstrap extends Bootstrapper
{
    public function boot(Dispatcher $dispatcher): void
    {
        parent::boot($dispatcher);
        // Konto verbinden: Domain-Prüfung /?mgd_verify=… beantworten (Baukasten 1.20)
        Setup::answerVerify();
        $this->registerPluginAutoloader();

        // Baukasten Meldung: max 1x am Tag, nur im Admin (nicht Besucher, nicht Wawi, nicht CLI)
        if (Setup::isBackend()) {
            $this->kit()?->ping();
        }

        $dispatcher->hookInto(\HOOK_MAILER_PRE_SEND, function (array $args): void {
            if ($this->option('mgd_order_confirmation_pdf', 'N') !== 'Y') {
                return;
            }
            $mail = $args['mail'] ?? null;
            $phpmailer = $args['phpmailer'] ?? null;
            if (!$mail instanceof MailInterface || !$phpmailer instanceof PHPMailer) {
                return;
            }
            try {
                (new OrderConfirmationNotice())->attach(
                    $phpmailer,
                    $mail->getTemplate()?->getID() ?? '',
                    $mail->getLanguage()->getIso()
                );
            } catch (\Throwable $e) {
                $this->logFailure($e);
            }
        });

        // Sicherheitsnetz: Fehler im Hinweis darf nie die Shopseite kippen (500er in 2.5.4)
        $dispatcher->hookInto(\HOOK_SMARTY_OUTPUTFILTER, function (array $args): void {
            try {
                $this->placeFrontend($args);
            } catch (\Throwable $e) {
                $this->logFailure($e);
            }
        }, 20);
    }

    // Hinweis + GARAN-Label ins fertige Dokument
    private function placeFrontend(array $args): void
    {
        $document = $args['document'] ?? null;
        $smarty = $args['smarty'] ?? null;
        if (!is_object($document) || !is_object($smarty)) {
            return;
        }

        $context = $this->detectContext($document);
        if ($context === null) {
            return;
        }

        $language = (new LanguageService('de'))->resolve(Shop::getLanguageCode());
        $baseUrl = $this->getPlugin()->getPaths()->getBaseURL();
        // Version dran, sonst hängt nach dem Update die alte Datei im Browser
        $stand = '?v=' . rawurlencode((string)$this->getPlugin()->getMeta()->getVersion());
        (new AssetPlacementService())->place(
            $document,
            $baseUrl . 'frontend/css/frontend.css' . $stand,
            $baseUrl . 'frontend/js/dialog.js' . $stand
        );

        $assetDirectory = __DIR__ . '/assets/eu';
        $integrity = new AssetIntegrityService($assetDirectory);
        $noticePath = $language . '/legal-guarantee-notice.svg';
        if (!$integrity->isValid($noticePath)) {
            return;
        }
        $renderer = new HtmlRenderer();
        $notice = $renderer->legalNotice(
            $language,
            $baseUrl . 'assets/eu/' . $noticePath,
            $context
        );
        $garan = '';
        $tab = null;
        $position = $this->option('mgd_garan_position', 'galerie');
        // Fehler beim GARAN darf den Pflichthinweis nicht mitreissen
        try {
            if ($context === 'product') {
                $article = $smarty->getTemplateVars('Artikel');
                if (is_object($article) || is_array($article)) {
                    $panel = '';
                    $garan = $this->garanFor([$article], $integrity, $assetDirectory, $language, false, $panel, $position !== 'aus');
                    if ($panel !== '' && $this->option('mgd_garan_reiter', 'Y') === 'Y') {
                        $tab = [
                            'title' => $language === 'en' ? 'Commercial guarantee' : 'Herstellergarantie',
                            'panel' => $panel,
                        ];
                    }
                }
            } elseif ($context === 'checkout') {
                // GARAN auch vor dem Bestellbutton
                $garan = $this->garanFor($this->cartArticles(), $integrity, $assetDirectory, $language, true);
            }
        } catch (\Throwable $e) {
            $this->logFailure($e);
            $garan = '';
            $tab = null;
        }

        (new DocumentPlacementService())->place($document, $notice, $garan, $position, $tab);
    }

    // Wert aus den Plugin Einstellungen
    private function option(string $name, string $default): string
    {
        $value = $this->getPlugin()->getConfig()->getValue($name);

        return is_string($value) && $value !== '' ? $value : $default;
    }

    // Artikel aus dem Warenkorb
    private function cartArticles(): array
    {
        $articles = [];
        foreach (Frontend::getCart()->PositionenArr as $position) {
            if ((int)$position->nPosTyp === \C_WARENKORBPOS_TYP_ARTIKEL && is_object($position->Artikel)) {
                $articles[] = $position->Artikel;
            }
        }

        return $articles;
    }

    // ausgefüllte Labels, gleiche Garantie pro Produktname nur 1x
    private function garanFor(
        array $articles,
        AssetIntegrityService $integrity,
        string $assetDirectory,
        string $language,
        bool $withName,
        string &$panel = '',
        bool $copyImage = false
    ): string {
        if (
            !$integrity->isValid('garan/garan-label-nested-display.svg')
            || !$integrity->isValid('garan/garan-label-colour.svg')
        ) {
            return '';
        }
        $filler = new GaranLabelFiller();
        $renderer = new HtmlRenderer();
        $labels = [];
        foreach ($articles as $article) {
            $result = (new GaranEligibilityService())->evaluate((new GaranAttributeReader())->read($article));
            if (!$result->isEligible()) {
                continue;
            }
            $data = $result->data();
            $name = $withName && is_object($article) ? (string)($article->cName ?? '') : '';
            $key = serialize([$data, $name]);
            if (isset($labels[$key])) {
                continue;
            }
            $fullSource = $filler->dataUri($filler->full(
                (string)file_get_contents($assetDirectory . '/garan/garan-label-colour.svg'),
                (float)$data['duration'],
                (string)$data['brand'],
                (string)$data['model']
            ));
            $panel = $renderer->garanPanel($language, $copyImage ? '' : $fullSource, $result);
            $labels[$key] = $renderer->garanLabel(
                $language,
                $filler->dataUri($filler->nested(
                    (string)file_get_contents($assetDirectory . '/garan/garan-label-nested-display.svg'),
                    (float)$data['duration']
                )),
                $fullSource,
                $result,
                count($labels) + 1,
                // JTL liefert den Namen schon maskiert
                html_entity_decode($name, ENT_QUOTES | ENT_HTML5, 'UTF-8')
            );
        }

        return implode('', $labels);
    }

    // Eintrag ins JTL Systemlog, darf selbst nie was kippen
    private function logFailure(\Throwable $e): void
    {
        try {
            Shop::Container()->getLogService()->warning(
                'MGD_EU_Garantiehinweise: ' . get_class($e) . ' in ' . basename($e->getFile()) . ':' . $e->getLine()
                . ' - ' . mb_substr($e->getMessage(), 0, 300, 'UTF-8')
            );
        } catch (\Throwable) {
            // kein Log möglich, egal
        }
    }

    public function installed()
    {
        parent::installed();
        $this->kit()?->ping(true);
    }

    public function enabled()
    {
        parent::enabled();
        $this->kit()?->ping(true);
    }

    public function updated($oldVersion, $newVersion)
    {
        parent::updated($oldVersion, $newVersion);
        // JTL hat hier noch die alte Version drin > neue mitgeben
        $this->kit((string) $newVersion)?->ping(true);
    }

    // beim Deinstallieren auch bei theme.michael-gahn.de abmelden
    public function uninstalled(bool $deleteData = true): void
    {
        $this->kit()?->uninstall($deleteData);
        parent::uninstalled($deleteData);
    }

    // Tabs aus dem Baukasten. JTL nimmt zuerst adminmenu/*.php, das hier greift nur wenn die Datei fehlt
    public function renderAdminMenuTab(string $tabName, int $menuID, JTLSmarty $smarty): string
    {
        return Setup::renderTab($this->kit(), $tabName) ?? parent::renderAdminMenuTab($tabName, $menuID, $smarty);
    }

    // Baukasten holen - nie Exception, null = tut einfach nix
    private function kit(?string $version = null): ?JtlKit
    {
        try {
            $this->registerPluginAutoloader();
            require_once __DIR__ . '/src/Admin/KitBridge.php';

            return Setup::forShop($this->getPlugin(), KitBridge::options($version));
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * JTL ordnet den Plugin-Namespace standardmäßig dem Plugin-Hauptordner zu.
     * Unsere Fachdienste liegen bewusst gesammelt in src; dieser kleine Loader
     * hält diese klare Struktur auch ohne zusätzlichen Composer-Build lauffähig.
     */
    private function registerPluginAutoloader(): void
    {
        // nur 1x registrieren (boot + installed)
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;
        spl_autoload_register(static function (string $class): void {
            $prefix = __NAMESPACE__ . '\\';
            if (!str_starts_with($class, $prefix)) {
                return;
            }

            $relative = substr($class, strlen($prefix));
            $file = __DIR__ . '/src/' . str_replace('\\', '/', $relative) . '.php';
            if (is_file($file)) {
                require_once $file;
            }
        });
    }

    private function detectContext(object $document): ?string
    {
        if ($document->find('#complete-order-button')->length > 0) {
            return 'checkout';
        }
        if ($document->find('#cart-checkout-btn')->length > 0) {
            return 'cart';
        }
        if ($document->find('#add-to-cart')->length > 0) {
            return 'product';
        }

        return null;
    }
}
