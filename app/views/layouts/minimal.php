<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= isset($title) ? htmlspecialchars($title) : 'Weiirdoo LMS' ?></title>
  <link rel="stylesheet" href="<?= APP_URL ?>/public/assets/css/app.css" />
</head>
<body style="background:var(--bg);">
  <main style="padding:2rem; max-width:900px; margin:0 auto;">
    <?php echo $content ?? ''; ?>
  </main>
</body>
</html>
