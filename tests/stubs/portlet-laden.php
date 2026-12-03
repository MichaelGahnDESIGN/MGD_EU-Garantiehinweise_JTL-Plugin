<?php declare(strict_types=1);

// eigener Prozess, sonst reisst ein Fatal den ganzen Testlauf mit
require __DIR__ . '/jtl-signaturen.php';
$plugin = dirname(__DIR__, 2) . '/plugin/MGD_EU_Garantiehinweise';
require $plugin . '/Bootstrap.php';
require $plugin . '/Portlets/EUGarantiehinweise/EUGarantiehinweise.php';

$portlet = new \Plugin\MGD_EU_Garantiehinweise\Portlets\EUGarantiehinweise\EUGarantiehinweise();
foreach ([true, false] as $isFrontend) {
    $instance = new \JTL\OPC\PortletInstance(['link-url' => '/Widerruf']);
    $portlet->initInstance($instance, $isFrontend);
    if ($instance->safeLinkUrl !== '/Widerruf') {
        exit(2);
    }
}
$portlet->getPropertyDesc();
$portlet->getButtonHtml();
echo 'GELADEN';
