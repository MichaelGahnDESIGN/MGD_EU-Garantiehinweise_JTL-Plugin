<?php declare(strict_types=1);

namespace Plugin\MGD_EU_Garantiehinweise\Frontend;

use Plugin\MGD_EU_Garantiehinweise\Garan\GaranEligibilityResult;
use Plugin\MGD_EU_Garantiehinweise\Garan\GaranLabelFiller;

/** Erzeugt sichere, vom Shop-Template unabhängige Frontend-Bausteine. */
final class HtmlRenderer
{
    public function legalNotice(string $language, string $assetUrl, string $context): string
    {
        $english = $language === 'en';
        $title = $english ? 'Your statutory guarantee rights' : 'Ihre gesetzlichen Gewährleistungsrechte';
        $text = $english
            ? 'You have statutory rights if goods are defective. These rights apply for at least two years and are not limited by a commercial guarantee.'
            : 'Bei mangelhafter Ware stehen Ihnen gesetzliche Rechte zu. Diese gelten mindestens zwei Jahre und werden durch eine freiwillige Garantie nicht eingeschränkt.';
        $alt = $english
            ? 'Official EU notice about the statutory legal guarantee'
            : 'Offizieller EU-Hinweis zur gesetzlichen Gewährleistung';
        $id = 'mgd-eu-notice-title-' . $this->escape($context);

        return '<section class="mgd-eu-notice mgd-eu-notice--' . $this->escape($context) . '" aria-labelledby="' . $id . '">' .
            '<img class="mgd-eu-notice__image" src="' . $this->escape($assetUrl) . '" alt="' . $this->escape($alt) . '">' .
            '<div class="mgd-eu-notice__copy"><strong id="' . $id . '">' . $this->escape($title) . '</strong>' .
            '<p>' . $this->escape($text) . '</p>' .
            // gleiches Ziel wie der QR Code
            '<a href="https://europa.eu/youreurope/' . ($english ? 'guarantees' : 'garantien') . '" target="_blank" rel="noopener noreferrer">' .
            ($english ? 'More on your rights (Your Europe)' : 'Mehr zu Ihren Rechten (Your Europe)') . '</a></div>' .
            '</section>';
    }

    // Quellen = fertig ausgefüllte Grafiken, $number für eindeutige IDs im Checkout
    public function garanLabel(
        string $language,
        string $compactSource,
        string $fullSource,
        GaranEligibilityResult $result,
        int $number = 1,
        string $productName = ''
    ): string
    {
        $data = $result->data();
        $english = $language === 'en';
        $title = $english ? 'Commercial durability guarantee' : 'Gewerbliche Haltbarkeitsgarantie';
        $years = GaranLabelFiller::formatYears((float)$data['duration']) . ($english ? ' years' : ' Jahre');
        $brand = (string)$data['brand'];
        $model = (string)$data['model'];
        $dialog = 'mgd-garan-dialog-' . $number;
        $heading = 'mgd-garan-title-' . $number;
        $alt = 'GARAN: ' . $years . ', ' . $brand . ', ' . $model;
        $product = $productName === '' ? '' : '<small class="mgd-garan__product">' . $this->escape($productName) . '</small>';

        // kein <form> hier drin! sonst schickt X im Checkout die Bestellung ab
        return '<section class="mgd-garan" aria-labelledby="' . $heading . '">' .
            '<button class="mgd-garan__trigger" type="button" data-mgd-dialog-open="' . $dialog . '" aria-controls="' . $dialog . '" aria-expanded="false" aria-haspopup="dialog">' .
            '<img src="' . $this->escape($compactSource) . '" alt="' . $this->escape('GARAN ' . $years) . '"><span><strong id="' . $heading . '">' . $this->escape($title) . '</strong>' .
            $product . '<small>' . $this->escape($years) . '</small></span></button>' .
            '<dialog class="mgd-garan__dialog" id="' . $dialog . '" aria-labelledby="' . $dialog . '-title">' .
            '<header class="mgd-garan__head"><h2 id="' . $dialog . '-title">' . $this->escape($title) . '</h2>' .
            '<button type="button" class="mgd-garan__close" data-mgd-dialog-close aria-label="' . ($english ? 'Close' : 'Schließen') . '">×</button></header>' .
            $this->garanDetails($language, $fullSource, $result) .
            '</dialog></section>';
    }

    // gleicher Inhalt wie im Fenster, nur offen im Reiter
    public function garanPanel(string $language, string $fullSource, GaranEligibilityResult $result, string $productName = ''): string
    {
        $head = $productName === '' ? '' : '<p class="mgd-garan__product">' . $this->escape($productName) . '</p>';

        return '<div class="mgd-garan-tab">' . $head . $this->garanDetails($language, $fullSource, $result) . '</div>';
    }

    private function garanDetails(string $language, string $fullSource, GaranEligibilityResult $result): string
    {
        $data = $result->data();
        $english = $language === 'en';
        $years = GaranLabelFiller::formatYears((float)$data['duration']) . ($english ? ' years' : ' Jahre');
        $brand = (string)$data['brand'];
        $model = (string)$data['model'];
        $alt = 'GARAN: ' . $years . ', ' . $brand . ', ' . $model;

        // leere Quelle = dialog.js holt die Grafik aus dem Fenster
        $src = $fullSource === '' ? 'data-mgd-copy="mgd-garan-dialog-1"' : 'src="' . $this->escape($fullSource) . '"';

        return '<div class="mgd-garan__label"><img ' . $src . ' alt="' . $this->escape($alt) . '"></div>' .
            '<dl class="mgd-garan__facts"><div class="mgd-garan__fact mgd-garan__fact--main"><dt>' . ($english ? 'Duration' : 'Dauer') . '</dt><dd>' . $this->escape($years) . '</dd></div>' .
            '<div class="mgd-garan__fact"><dt>' . ($english ? 'Brand' : 'Marke') . '</dt><dd>' . $this->escape($brand) . '</dd></div>' .
            '<div class="mgd-garan__fact"><dt>' . ($english ? 'Model' : 'Modell') . '</dt><dd>' . $this->escape($model) . '</dd></div></dl>' .
            '<p class="mgd-garan__hint">' . ($english
                ? 'The producer guarantees that this product stays durable for the stated time. Your legal rights stay unchanged.'
                : 'Der Hersteller garantiert, dass das Produkt für diese Zeit haltbar bleibt. Ihre gesetzlichen Rechte bleiben davon unberührt.') . '</p>' .
            '<footer class="mgd-garan__actions"><a class="btn btn-primary" href="' . $this->escape((string)$data['terms_url']) . '" target="_blank" rel="noopener noreferrer">' .
            ($english ? 'Read guarantee terms' : 'Garantiebedingungen lesen') . '</a>' .
            '<a class="mgd-garan__europa" href="https://europa.eu/youreurope/commercial-guarantee-durability/index.htm" target="_blank" rel="noopener noreferrer">' .
            ($english ? 'What the GARAN label means' : 'Was das GARAN-Label bedeutet') . '</a></footer>';
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
