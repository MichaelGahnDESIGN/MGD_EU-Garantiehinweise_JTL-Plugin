<?php declare(strict_types=1);

namespace Plugin\MGD_EU_Garantiehinweise\Mail;

use PHPMailer\PHPMailer\PHPMailer;
use Plugin\MGD_EU_Garantiehinweise\Language\LanguageService;

final class OrderConfirmationNotice
{
    public function attach(PHPMailer $mailer, string $templateId, string $locale): void
    {
        if ($templateId !== 'core_jtl_bestellbestaetigung') {
            return;
        }

        $language = (new LanguageService())->resolve($locale);
        $english = $language === 'en';
        $name = $english ? 'EU-Legal-Guarantee.pdf' : 'EU-Gewaehrleistung.pdf';
        foreach ($mailer->getAttachments() as $attachment) {
            if (($attachment[2] ?? null) === $name) {
                return;
            }
            // Neuere JTL-Versionen können bereits eine eigene EU-PDF-Beilage erzeugen.
            $existingPath = $attachment[0] ?? null;
            if (is_string($existingPath) && preg_match('~/guarantee-pdfs/warranty_[a-z]{2}(?:[-_][a-z]{2})?\.pdf$~iD', $existingPath) === 1) {
                return;
            }
        }

        // Feste Pfade zur Originalgrafik. Fehlt die Datei, bleibt die Kundenmail versandfähig.
        $path = __DIR__ . '/documents/legal-guarantee-' . $language . '.pdf';
        if (!is_readable($path) || !$mailer->addAttachment($path, $name, 'base64', 'application/pdf')) {
            return;
        }

        $note = $english
            ? 'The official EU notice on the legal guarantee is attached as a PDF.'
            : 'Die offizielle EU-Information zur gesetzlichen Gewährleistung finden Sie als PDF im Anhang.';

        if (stripos($mailer->ContentType, 'text/html') === 0) {
            $paragraph = '<p>' . htmlspecialchars($note, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
            $position = strripos($mailer->Body, '</body>');
            $mailer->Body = $position === false
                ? $mailer->Body . $paragraph
                : substr_replace($mailer->Body, $paragraph, $position, 0);
        } else {
            $mailer->Body .= "\n\n" . $note;
        }

        if ($mailer->AltBody !== '') {
            $mailer->AltBody .= "\n\n" . $note;
        }
    }
}
