<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>404 – Page introuvable</title>
  <?php if (defined('APP_URL')): ?>
    <link rel="stylesheet" href="<?= APP_URL ?>/public/assets/css/app.css" />
  <?php endif; ?>
</head>
<body style="background:#F9FAFB;font-family:system-ui,sans-serif;margin:0;display:flex;align-items:center;justify-content:center;min-height:100vh">
  <div style="text-align:center;padding:2rem">
    <div style="font-size:5rem;margin-bottom:1rem">🔍</div>
    <h1 style="font-size:3rem;font-weight:800;color:#111827;margin:0 0 .5rem">404</h1>
    <p style="color:#6B7280;margin:0 0 2rem">La page que vous cherchez est introuvable.</p>
    <a style="background:#F4B400;color:#111827;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:700"
       href="<?= defined('APP_URL') ? APP_URL : '' ?>/">Retour à l'accueil</a>
  </div>
</body>
</html>
