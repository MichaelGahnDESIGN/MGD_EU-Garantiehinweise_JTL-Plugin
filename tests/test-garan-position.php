<?php declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use Plugin\MGD_EU_Garantiehinweise\Frontend\DocumentPlacementService;
use Plugin\MGD_EU_Garantiehinweise\Frontend\HtmlRenderer;
use Plugin\MGD_EU_Garantiehinweise\Garan\GaranEligibilityResult;

// Mini-phpQuery: merkt sich nur wo was eingefügt wird
final class PosTestDoc
{
    public array $log = [];

    public function __construct(private array $da) {}

    public function find(string $sel): object
    {
        return new class($this, $sel, in_array($sel, $this->da, true)) {
            public int $length;
            public function __construct(private PosTestDoc $doc, private string $sel, bool $da) { $this->length = $da ? 1 : 0; }
            public function eq(int $i): self { return $this; }
            public function before(string $h): void { $this->doc->log[] = ['before', $this->sel, $h]; }
            public function after(string $h): void { $this->doc->log[] = ['after', $this->sel, $h]; }
            public function append(string $h): void { $this->doc->log[] = ['append', $this->sel, $h]; }
            public function prepend(string $h): void { $this->doc->log[] = ['prepend', $this->sel, $h]; }
        };
    }
}

$dienst = new DocumentPlacementService();
$seite = ['#image_wrapper', '#add-to-cart', '#product-tabs', '#label-description', '#tab-content-product-tabs', '#tab-description'];
$lauf = static function (array $da, string $pos, bool $reiter) use ($dienst): array {
    $doc = new PosTestDoc($da);
    $dienst->place($doc, '', '<L>', $pos, $reiter ? ['title' => 'Reiter', 'panel' => '<P>'] : null);
    return array_values(array_filter($doc->log, static fn (array $e): bool => $e[2] !== ''));
};
// Reihenfolge der Einfügungen ist egal
$wo = static function (array $log): array {
    $orte = array_map(static fn (array $e): string => $e[0] . ' ' . $e[1], $log);
    sort($orte);
    return $orte;
};

assert($wo($lauf($seite, 'galerie', false)) === ['after #image_wrapper']);
assert($wo($lauf($seite, 'ueber_warenkorb', false)) === ['before #add-to-cart']);
assert($wo($lauf($seite, 'unter_warenkorb', false)) === ['after #add-to-cart']);
assert($wo($lauf($seite, 'quatsch', false)) === ['after #image_wrapper']);
assert($wo($lauf($seite, 'galerie', true)) === ['after #image_wrapper', 'after #label-description', 'after #tab-description']);
// nur Reiter
assert($wo($lauf($seite, 'aus', true)) === ['after #label-description', 'after #tab-description']);
// ohne eigene Grafik wird die aus dem Fenster kopiert, sonst ~300 KB doppelt
$kopie = (new \Plugin\MGD_EU_Garantiehinweise\Frontend\HtmlRenderer())->garanPanel('de', '', new \Plugin\MGD_EU_Garantiehinweise\Garan\GaranEligibilityResult(true, [], ['duration' => 3.0, 'brand' => 'M', 'model' => 'X', 'terms_url' => 'https://example.org/b']));
assert(str_contains($kopie, 'data-mgd-copy="mgd-garan-dialog-1"') && !str_contains($kopie, 'src=""'));
// Label darf nie ganz verschwinden
assert($wo($lauf($seite, 'aus', false)) === ['after #image_wrapper']);
assert($wo($lauf(['#image_wrapper', '#add-to-cart'], 'aus', true)) === ['after #image_wrapper']);
// ohne Beschreibung nach vorne in die Reiter
assert($wo($lauf(['#product-tabs', '#tab-content-product-tabs'], 'aus', true)) === ['prepend #product-tabs', 'prepend #tab-content-product-tabs']);
// Checkout bleibt vor dem Bestellbutton, egal was eingestellt ist
assert($wo($lauf(['#complete-order-button'], 'aus', false)) === ['before #complete-order-button']);

$result = new GaranEligibilityResult(true, [], ['duration' => 3.0, 'brand' => '<b>M</b>', 'model' => 'X', 'terms_url' => 'https://example.org/b']);
$panel = (new HtmlRenderer())->garanPanel('de', '/voll.svg', $result);
assert(str_contains($panel, 'class="mgd-garan-tab"') && str_contains($panel, '/voll.svg'));
assert(str_contains($panel, '3 Jahre') && !str_contains($panel, '<b>') && !str_contains($panel, '<dialog'));
