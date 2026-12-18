<?php declare(strict_types=1);

namespace PHPMailer\PHPMailer {
    class PHPMailer
    {
        public string $Body = '<html><body>Musterbestellung</body></html>';
        public string $AltBody = 'Musterbestellung';
        public string $ContentType = 'text/html';
        private array $attachments = [];

        public function getAttachments(): array
        {
            return $this->attachments;
        }

        public function addAttachment(string $file, string $name, string $encoding, string $mime): bool
        {
            $this->attachments[] = [$file, basename($file), $name, $encoding, $mime];

            return true;
        }
    }
}

namespace {
    use PHPMailer\PHPMailer\PHPMailer;
    use Plugin\MGD_EU_Garantiehinweise\Mail\OrderConfirmationNotice;

    require_once __DIR__ . '/bootstrap.php';

    $notice = new OrderConfirmationNotice();
    $mail = new PHPMailer();
    $notice->attach($mail, 'core_jtl_lieferschein', 'de');
    assert($mail->getAttachments() === []);

    $mail->addAttachment(__FILE__, 'bestehend.txt', 'base64', 'text/plain');
    $notice->attach($mail, 'core_jtl_bestellbestaetigung', 'de');
    $notice->attach($mail, 'core_jtl_bestellbestaetigung', 'de');
    $attachments = $mail->getAttachments();
    assert(count($attachments) === 2);
    assert($attachments[0][2] === 'bestehend.txt');
    assert($attachments[1][2] === 'EU-Gewaehrleistung.pdf' && $attachments[1][4] === 'application/pdf');
    assert(str_ends_with($mail->Body, '</p></body></html>'));
    assert(substr_count($mail->AltBody, 'PDF im Anhang') === 1);

    $native = new PHPMailer();
    $native->addAttachment('/shop/templates_c/guarantee-pdfs/warranty_de.pdf', 'Gesetzliche-Gewaehrleistung-123.pdf', 'base64', 'application/pdf');
    $notice->attach($native, 'core_jtl_bestellbestaetigung', 'de');
    assert(count($native->getAttachments()) === 1);

    $english = new PHPMailer();
    $english->ContentType = 'text/plain';
    $english->Body = 'Sample order';
    $notice->attach($english, 'core_jtl_bestellbestaetigung', 'eng');
    assert($english->getAttachments()[0][2] === 'EU-Legal-Guarantee.pdf');
    assert(str_contains($english->Body, 'attached as a PDF'));
    foreach ([$attachments[1], $english->getAttachments()[0]] as $attachment) {
        $manifest = json_decode(file_get_contents(dirname($attachment[0]) . '/sources.json'), true, 32, JSON_THROW_ON_ERROR);
        assert(hash_file('sha256', $attachment[0]) === $manifest['files'][basename($attachment[0])]['sha256']);
    }
}
