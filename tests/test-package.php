<?php declare(strict_types=1);

$version = (string) simplexml_load_file(dirname(__DIR__) . '/plugin/MGD_EU_Garantiehinweise/info.xml')->Version; // aus info.xml statt fest
$wurzel = dirname(__DIR__);
$archiv = $wurzel . '/dist/MGD_EU-Garantiehinweise_JTL-Plugin-' . $version . '.zip';

if (!is_file($archiv)) {
    passthru('bash ' . escapeshellarg($wurzel . '/scripts/build-release.sh') . ' ' . escapeshellarg($version), $status);
    assert($status === 0);
}

$ausgabe = shell_exec('unzip -Z1 ' . escapeshellarg($archiv));
assert(is_string($ausgabe));
$dateien = array_values(array_filter(explode("\n", trim($ausgabe))));
assert($dateien !== []);

foreach ($dateien as $datei) {
    assert(str_starts_with($datei, 'MGD_EU_Garantiehinweise/'));
    assert(!str_contains($datei, '/tests/'));
    assert(!str_contains($datei, '/.git/'));
    assert(!str_contains($datei, 'zauberwort'));
}

foreach (['MGD_EU_Garantiehinweise/info.xml', 'MGD_EU_Garantiehinweise/LICENSE', 'MGD_EU_Garantiehinweise/Bootstrap.php', 'MGD_EU_Garantiehinweise/src/Mail/documents/legal-guarantee-de.pdf', 'MGD_EU_Garantiehinweise/src/Mail/documents/legal-guarantee-en.pdf', 'MGD_EU_Garantiehinweise/assets/eu/manifest.json', 'MGD_EU_Garantiehinweise/Portlets/EUGarantiehinweise/EUGarantiehinweise.php'] as $pflichtdatei) {
    assert(in_array($pflichtdatei, $dateien, true));
}
