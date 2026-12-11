<?php declare(strict_types=1);

namespace Plugin\MGD_EU_Garantiehinweise\Garan;

/**
 * Füllt die freien Felder der offiziellen EU-Grafiken (XX, Marke, Modell).
 * Die Originaldateien bleiben unangetastet, gefüllt wird nur im Speicher.
 */
final class GaranLabelFiller
{
    // Arial statt Inter - so von Michael entschieden
    private const FONT = 'font-family:Arial,Helvetica,sans-serif';

    // Platz in SVG Einheiten
    private const MAX_YEARS = 112.0;
    private const MAX_NAME = 125.0;

    public static function formatYears(float $years): string
    {
        return floor($years) === $years ? (string)(int)$years : number_format($years, 1, ',', '');
    }

    // passt der Name ins Feld? (9px)
    public static function nameFits(string $name): bool
    {
        return self::width($name, 9.0) <= self::MAX_NAME;
    }

    // grosse Zahl neben dem Kalender (80px fett)
    public static function yearsFit(float $years): bool
    {
        return self::width(self::formatYears($years), 80.0) <= self::MAX_YEARS;
    }

    public function full(string $svg, float $years, string $brand, string $model): string
    {
        $svg = $this->replace($svg, 'Brand/Trademark', 'translate(6.32 74.52)', 'start', $brand);
        $svg = $this->replace($svg, 'Model identifier', 'translate(262.97 74.52)', 'end', $model);

        return $this->replace($svg, 'XX', 'translate(117 150.57)', 'end', self::formatYears($years));
    }

    public function nested(string $svg, float $years): string
    {
        return $this->replace($svg, 'XX', 'translate(39.5 46.65)', 'middle', self::formatYears($years));
    }

    // für <img src>, nur das Nötigste kodiert damit gzip noch was bringt
    public function dataUri(string $svg): string
    {
        return 'data:image/svg+xml;charset=utf-8,' . str_replace(
            ['%', '#', '"', '<', '>', "\r", "\n"],
            ['%25', '%23', '%22', '%3C', '%3E', '%0D', '%0A'],
            $svg
        );
    }

    // genau das eine <text> mit dem Platzhalter austauschen
    private function replace(string $svg, string $placeholder, string $position, string $anchor, string $value): string
    {
        $found = 0;
        $result = preg_replace_callback(
            '~<text class="([^"]+)" transform="[^"]*">(.*?)</text>~s',
            function (array $m) use ($placeholder, $position, $anchor, $value, &$found): string {
                if (trim(strip_tags($m[2])) !== $placeholder) {
                    return $m[0];
                }
                $found++;

                return '<text class="' . $m[1] . '" transform="' . $position . '" text-anchor="' . $anchor
                    . '" style="' . self::FONT . '">'
                    . htmlspecialchars($value, ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE, 'UTF-8') . '</text>';
            },
            $svg
        );
        if ($result === null || $found !== 1) {
            throw new \RuntimeException('GARAN Platzhalter nicht gefunden: ' . $placeholder);
        }

        return $result;
    }

    // grob geschätzte Arial Breite, lieber etwas zu breit
    private static function width(string $text, float $size): float
    {
        $em = 0.0;
        foreach (preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [] as $char) {
            $em += match (true) {
                str_contains('0123456789', $char) => 0.556,
                str_contains("ijlI.,:;'|! ", $char) => 0.278,
                str_contains('frt()-/[]', $char) => 0.36,
                str_contains('MW@%mw', $char) => 0.9,
                preg_match('/^\p{Lu}$/u', $char) === 1 => 0.72,
                default => 0.57,
            };
        }

        return $em * $size;
    }
}
