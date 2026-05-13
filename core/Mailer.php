<?php

class Mailer {
    /**
     * Sends an HTML email. On failure (no mail server configured),
     * falls back to logging the message in storage/mail_log/ so
     * dev links remain accessible without a real mail server.
     */
    public static function send(string $to, string $subject, string $htmlBody): bool {
        $from    = defined('APP_NAME') ? APP_NAME : 'Weiirdoo LMS';
        $headers = implode("\r\n", [
            'From: ' . $from . ' <noreply@weiirdoo.com>',
            'Reply-To: noreply@weiirdoo.com',
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'X-Mailer: PHP/' . PHP_VERSION,
        ]);

        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $sent = @mail($to, $encodedSubject, $htmlBody, $headers);

        // Always log to file — useful in dev (WAMP) where mail() is not configured
        self::logMail($to, $subject, $htmlBody);

        return $sent;
    }

    public static function resetPasswordEmail(string $to, string $name, string $resetUrl): bool {
        $subject = 'Réinitialisation de votre mot de passe – Weiirdoo LMS';
        $html = self::template($name, $subject,
            '<p>Vous avez demandé à réinitialiser votre mot de passe sur <strong>Weiirdoo LMS</strong>.</p>
             <p>Cliquez sur le bouton ci-dessous dans la prochaine heure :</p>
             <p style="text-align:center;margin:32px 0">
               <a href="' . htmlspecialchars($resetUrl) . '"
                  style="background:#F4B400;color:#111827;padding:14px 32px;border-radius:8px;
                         text-decoration:none;font-weight:700;font-size:16px;display:inline-block">
                 Réinitialiser mon mot de passe
               </a>
             </p>
             <p>Ou copiez ce lien dans votre navigateur :<br>
               <a href="' . htmlspecialchars($resetUrl) . '" style="color:#F4B400">' . htmlspecialchars($resetUrl) . '</a>
             </p>
             <p style="color:#6B7280;font-size:14px">
               Si vous n\'avez pas demandé cette réinitialisation, ignorez cet email.
               Votre mot de passe ne sera pas modifié.
             </p>'
        );
        return self::send($to, $subject, $html);
    }

    private static function template(string $name, string $title, string $body): string {
        return '<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>' . htmlspecialchars($title) . '</title></head>
<body style="margin:0;padding:0;background:#F9FAFB;font-family:Arial,sans-serif;color:#111827">
  <div style="max-width:560px;margin:40px auto;background:#fff;border-radius:12px;
              border:1px solid #E5E7EB;overflow:hidden">
    <div style="background:#F4B400;padding:24px 32px;text-align:center">
      <div style="font-size:24px;font-weight:800;color:#111827">Weiirdoo LMS</div>
    </div>
    <div style="padding:32px">
      <p>Bonjour <strong>' . htmlspecialchars($name) . '</strong>,</p>
      ' . $body . '
    </div>
    <div style="background:#F9FAFB;padding:16px 32px;text-align:center;
                color:#9CA3AF;font-size:13px;border-top:1px solid #E5E7EB">
      Weiirdoo LMS · Plateforme de formation en ligne
    </div>
  </div>
</body></html>';
    }

    private static function logMail(string $to, string $subject, string $htmlBody): void {
        $logDir = defined('STORAGE_PATH') ? STORAGE_PATH . 'mail_log/' : __DIR__ . '/../storage/mail_log/';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        $logFile = $logDir . date('Y-m-d') . '.log';
        $entry = date('[Y-m-d H:i:s]')
            . "\nTO: $to\nSUBJECT: $subject\n"
            . strip_tags($htmlBody)
            . "\n" . str_repeat('-', 70) . "\n\n";
        file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
    }
}
