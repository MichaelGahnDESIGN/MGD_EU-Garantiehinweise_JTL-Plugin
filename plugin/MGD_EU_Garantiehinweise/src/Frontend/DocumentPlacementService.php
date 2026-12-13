<?php declare(strict_types=1);

namespace Plugin\MGD_EU_Garantiehinweise\Frontend;

/** Fügt HTML idempotent an stabile NOVA-Elemente ein. */
final class DocumentPlacementService
{
    public const POSITIONEN = ['galerie', 'ueber_warenkorb', 'unter_warenkorb', 'aus'];

    /** @param array{title:string,panel:string}|null $tab eigener Reiter auf der Produktseite */
    public function place(
        object $document,
        string $legalNotice,
        string $garanLabel = '',
        string $position = 'galerie',
        ?array $tab = null
    ): void {
        if ($document->find('.mgd-eu-notice')->length === 0) {
            $this->placeLegalNotice($document, $legalNotice);
        }
        if ($garanLabel === '' || $document->find('.mgd-garan')->length > 0 || $document->find('.mgd-garan-tab')->length > 0) {
            return;
        }
        // Checkout: immer direkt vor den Bestellbutton
        $order = $document->find('#complete-order-button')->eq(0);
        if ($order->length > 0) {
            $order->before($garanLabel);
            return;
        }
        $position = in_array($position, self::POSITIONEN, true) ? $position : 'galerie';
        $imReiter = $tab !== null && $this->placeTab($document, $tab['title'], $tab['panel']);
        if ($position === 'aus') {
            if ($imReiter) {
                return;
            }
            // kein Reiter im Template > Label nicht verschlucken
            $position = 'galerie';
        }

        $gallery = $document->find('#image_wrapper')->eq(0);
        $buyBox = $document->find('#add-to-cart')->eq(0);
        if ($position === 'unter_warenkorb' && $buyBox->length > 0) {
            $buyBox->after($garanLabel);
        } elseif ($position === 'galerie' && $gallery->length > 0) {
            $gallery->after($garanLabel);
        } else {
            $buyBox->before($garanLabel);
        }
    }

    // NOVA Reiter zwischen Beschreibung und Bewertungen
    private function placeTab(object $document, string $title, string $panel): bool
    {
        $nav = $document->find('#product-tabs')->eq(0);
        $content = $document->find('#tab-content-product-tabs')->eq(0);
        if ($nav->length === 0 || $content->length === 0) {
            return false;
        }
        $link = '<li class="nav-item" id="label-mgd-garan" role="presentation"><a class="nav-link" href="#tab-mgd-garan" data-toggle="tab" role="tab" aria-controls="tab-mgd-garan" id="tab-link-mgd-garan">'
            . htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</a></li>';
        $pane = '<div class="tab-pane fade" id="tab-mgd-garan" role="tabpanel" aria-labelledby="tab-link-mgd-garan">' . $panel . '</div>';

        $descLink = $document->find('#label-description')->eq(0);
        $descLink->length > 0 ? $descLink->after($link) : $nav->prepend($link);
        $descPane = $document->find('#tab-description')->eq(0);
        $descPane->length > 0 ? $descPane->after($pane) : $content->prepend($pane);

        return true;
    }

    private function placeLegalNotice(object $document, string $html): void
    {
        foreach (['#complete-order-button', '#cart-checkout-btn'] as $selector) {
            $target = $document->find($selector)->eq(0);
            if ($target->length > 0) {
                $target->before($html);
                return;
            }
        }
        $buyBox = $document->find('#add-to-cart')->eq(0);
        if ($buyBox->length > 0) {
            $buyBox->after($html);
        }
    }
}
