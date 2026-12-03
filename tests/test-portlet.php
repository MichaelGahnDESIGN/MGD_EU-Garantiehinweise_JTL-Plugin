<?php declare(strict_types=1);

$wurzel = dirname(__DIR__) . '/plugin/MGD_EU_Garantiehinweise/Portlets/EUGarantiehinweise';
$klasse = file_get_contents($wurzel . '/EUGarantiehinweise.php');
$template = file_get_contents($wurzel . '/EUGarantiehinweise.tpl');

assert(is_string($klasse) && str_contains($klasse, 'final class EUGarantiehinweise extends Portlet'));
assert(str_contains($klasse, 'InputType::RICHTEXT'));
assert(is_string($template) && str_contains($template, "|escape:'html'"));
assert(str_contains($template, 'aria-labelledby'));
assert(str_contains($klasse, 'normalizeInternalPath'));
assert(str_contains($klasse, "str_starts_with(\$path, '//')"));
assert(str_contains($template, '$instance->safeLinkUrl'));
assert(!str_contains($template, "href=\"{\$instance->getProperty('link-url')"));

// Portlet Gruppe + keine alten Grüntöne im GARAN Teil
assert(str_contains((string) file_get_contents(dirname(__DIR__) . '/plugin/MGD_EU_Garantiehinweise/info.xml'), '<Group>MGD Tools</Group>'));
$css = (string) file_get_contents(dirname(__DIR__) . '/plugin/MGD_EU_Garantiehinweise/frontend/css/frontend.css');
assert(preg_match('/^\.mgd-garan[^\n]*(#236b3a|#1e2922|#d9e2dc)/m', $css) === 0);

// Signaturen gegen JTL Eltern prüfen (2.5.6 > Fatal bei initInstance)
$ausgabe = [];
$code = 1;
exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . '/stubs/portlet-laden.php') . ' 2>&1', $ausgabe, $code);
assert($code === 0 && implode('', $ausgabe) === 'GELADEN', implode("\n", $ausgabe));
