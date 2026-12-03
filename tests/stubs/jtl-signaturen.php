<?php

// JTL Elternklassen nachgebaut > Signaturen 1:1 aus includes/src (JTL 5)
namespace JTL\Events {
    class Dispatcher {}
}

namespace JTL\Smarty {
    class JTLSmarty {}
}

namespace JTL\OPC {
    class InputType
    {
        public const TEXT = 'text';
        public const RICHTEXT = 'richtext';
    }

    class PortletInstance
    {
        private array $runtime = [];
        public function __construct(private array $props = []) {}
        public function getProperty(string $name): mixed { return $this->props[$name] ?? ''; }
        public function __get(string $name): mixed { return $this->runtime[$name] ?? $this->getProperty($name); }
        public function __set(string $name, mixed $value): void { $this->runtime[$name] = $value; }
    }

    // trait wie bei JTL
    trait PortletHtml
    {
        public function getButtonHtml(): string { return ''; }
        public function getFontAwesomeButtonHtml(string $faClasses): string { return $faClasses; }
    }

    class Portlet
    {
        use PortletHtml;
        public function initInstance(PortletInstance $instance, bool $isFrontend = true): void {}
        public function getPropertyDesc(): array { return []; }
    }
}

namespace JTL\Plugin {
    abstract class Bootstrapper
    {
        public function boot(\JTL\Events\Dispatcher $dispatcher) {}
        public function installed() {}
        public function uninstalled(bool $deleteData = true) {}
        public function enabled() {}
        public function updated($oldVersion, $newVersion) {}
        public function renderAdminMenuTab(string $tabName, int $menuID, \JTL\Smarty\JTLSmarty $smarty): string { return ''; }
    }
}
