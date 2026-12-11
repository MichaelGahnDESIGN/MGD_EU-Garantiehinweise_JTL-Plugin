<?php declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use Plugin\MGD_EU_Garantiehinweise\Garan\GaranLabelFiller;

$ordner = dirname(__DIR__) . '/plugin/MGD_EU_Garantiehinweise/assets/eu/garan/';
$voll = (string)file_get_contents($ordner . 'garan-label-colour.svg');
$klein = (string)file_get_contents($ordner . 'garan-label-nested-display.svg');
$filler = new GaranLabelFiller();

$fertig = $filler->full($voll, 3.0, 'Müller & Söhne <b>', 'Modell "1"');
assert(!str_contains($fertig, '>XX<') && !str_contains($fertig, 'rademark') && !str_contains($fertig, 'Model identifier'));
assert(str_contains($fertig, 'Müller &amp; Söhne &lt;b&gt;') && str_contains($fertig, '>3</text>'));
assert(simplexml_load_string($fertig) !== false);

// alles ausserhalb der Felder bleibt Original
$ohne = static fn (string $svg): string => (string)preg_replace('~<text\b.*?</text>~s', '', $svg);
assert($ohne($fertig) === $ohne($voll));

$mini = $filler->nested($klein, 2.5);
assert(str_contains($mini, '>2,5</text>') && !str_contains($mini, '>XX<') && $ohne($mini) === $ohne($klein));

$uri = $filler->dataUri($fertig);
assert(!str_contains($uri, '"') && !str_contains($uri, '#'));
assert(rawurldecode(substr($uri, strpos($uri, ',') + 1)) === $fertig);
