<?php
define('APP_NAME',    'Weiirdoo LMS');
define('APP_URL',     'http://localhost/weiirdoo_formation');
define('APP_VERSION', '1.0.0');
define('APP_SECRET',  'weiirdoo-change-this-in-production-' . md5(__DIR__)); // clé HMAC

define('UPLOAD_PATH',       __DIR__ . '/../public/uploads/');
define('STORAGE_PATH',      __DIR__ . '/../storage/');
define('CERTIFICATES_PATH', __DIR__ . '/../storage/certificates/');
define('SESSION_LIFETIME',  3600 * 8); // 8 heures

// ── Mail (WAMP : utilisez Fake Sendmail ou configurez SMTP) ─────
// Pour activer l'envoi réel sous WAMP :
//   1. Téléchargez sendmail for Windows : https://www.glob.com.au/sendmail/
//   2. Configurez php.ini : SMTP = smtp.votredomaine.com, smtp_port = 587
//   3. Ou pointez sendmail_path vers fake sendmail pour les tests
// define('MAIL_FROM', 'noreply@weiirdoo.com');

// ── Session options (passées à session_start() dans index.php) ───
define('SESSION_OPTIONS', [
    'use_strict_mode' => 1,
    'cookie_httponly' => 1,
    'cookie_samesite' => 'Lax',
    // 'cookie_secure' => 1, // Décommenter en production HTTPS
]);
