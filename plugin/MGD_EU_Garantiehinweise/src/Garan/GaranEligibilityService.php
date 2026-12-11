<?php declare(strict_types=1);

namespace Plugin\MGD_EU_Garantiehinweise\Garan;

use Plugin\MGD_EU_Garantiehinweise\Security\ExternalUrlValidator;

/**
 * Prüft konservativ, ob alle Voraussetzungen für das GARAN-Label vorliegen.
 */
final class GaranEligibilityService
{
    public function __construct(private readonly ?ExternalUrlValidator $urlValidator = null)
    {
    }

    /** @param array<string, mixed> $attributes */
    public function evaluate(array $attributes): GaranEligibilityResult
    {
        $errors   = [];
        $active   = trim((string)($attributes['mgd_garan_aktiv'] ?? ''));
        $duration = trim((string)($attributes['mgd_garan_jahre'] ?? ''));
        $brand    = trim((string)($attributes['mgd_garan_marke'] ?? ''));
        $model    = trim((string)($attributes['mgd_garan_modell'] ?? ''));
        $url      = trim((string)($attributes['mgd_garan_bedingungen_url'] ?? ''));

        if ($active !== '1') {
            $errors[] = 'inactive';
        }
        // Wawi: 2,5 und 2.5 ok, sonst nur ganze Jahre
        $years = preg_match('/^\d{1,2}([.,][05]0*)?$/', $duration) === 1
            ? (float)str_replace(',', '.', $duration)
            : 0.0;
        if ($years <= 2.0) {
            $errors[] = 'duration_invalid';
        } elseif (!GaranLabelFiller::yearsFit($years)) {
            $errors[] = 'duration_too_wide';
        }
        if ($brand === '') {
            $errors[] = 'brand_missing';
        } elseif (!GaranLabelFiller::nameFits($brand)) {
            $errors[] = 'brand_too_long';
        }
        if ($model === '') {
            $errors[] = 'model_missing';
        } elseif (!GaranLabelFiller::nameFits($model)) {
            $errors[] = 'model_too_long';
        }

        $validator = $this->urlValidator ?? new ExternalUrlValidator();
        if (!$validator->isValid($url)) {
            $errors[] = 'terms_url_invalid';
        }

        return new GaranEligibilityResult($errors === [], $errors, [
            'duration' => $years,
            'brand' => $brand,
            'model' => $model,
            'terms_url' => $url,
        ]);
    }
}

