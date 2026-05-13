<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= isset($title) ? htmlspecialchars($title) . ' – Weiirdoo LMS' : 'Weiirdoo LMS' ?></title>
  <link rel="stylesheet" href="<?= APP_URL ?>/public/assets/css/app.css" />
  <!-- Prevent dark mode flash -->
  <script>
    (function(){
      var t=localStorage.getItem('weiirdoo_theme');
      if(t) document.documentElement.setAttribute('data-theme',t);
    })();
  </script>
  <?php if (isset($extraHead)) echo $extraHead; ?>
</head>
<body>
<div class="app-layout">

  <!-- ── Sidebar ─────────────────────────────────── -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <a href="<?= APP_URL ?>/">
        <span class="logo-icon">W</span>
        <span>Weiirdoo</span>
      </a>
    </div>

    <nav class="sidebar-nav">
      <?php if (!empty($user) && isset($user['role'])): ?>

        <?php if ($user['role'] === 'admin'): ?>
          <div class="nav-section">
            <span class="nav-section-label">Administration</span>
            <a class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'admin/dashboard') ? 'active' : '' ?>"
               href="<?= APP_URL ?>/admin/dashboard">
              <span class="nav-icon">📊</span> Dashboard
            </a>
            <a class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'admin/users') ? 'active' : '' ?>"
               href="<?= APP_URL ?>/admin/users">
              <span class="nav-icon">👥</span> Utilisateurs
            </a>
            <a class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'admin/courses') ? 'active' : '' ?>"
               href="<?= APP_URL ?>/admin/courses">
              <span class="nav-icon">📚</span> Formations
            </a>
          </div>

        <?php elseif ($user['role'] === 'formateur'): ?>
          <div class="nav-section">
            <span class="nav-section-label">Espace formateur</span>
            <a class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'formateur/dashboard') ? 'active' : '' ?>"
               href="<?= APP_URL ?>/formateur/dashboard">
              <span class="nav-icon">📊</span> Dashboard
            </a>
            <a class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'formateur/courses') ? 'active' : '' ?>"
               href="<?= APP_URL ?>/formateur/courses">
              <span class="nav-icon">📚</span> Mes formations
            </a>
            <a class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'formateur/students') ? 'active' : '' ?>"
               href="<?= APP_URL ?>/formateur/students">
              <span class="nav-icon">🎓</span> Mes stagiaires
            </a>
          </div>

        <?php else: ?>
          <div class="nav-section">
            <span class="nav-section-label">Mon espace</span>
            <a class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'stagiaire/dashboard') ? 'active' : '' ?>"
               href="<?= APP_URL ?>/stagiaire/dashboard">
              <span class="nav-icon">🏠</span> Accueil
            </a>
            <a class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'stagiaire/courses') ? 'active' : '' ?>"
               href="<?= APP_URL ?>/stagiaire/courses">
              <span class="nav-icon">📖</span> Catalogue
            </a>
            <a class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], 'stagiaire/certificates') ? 'active' : '' ?>"
               href="<?= APP_URL ?>/stagiaire/certificates">
              <span class="nav-icon">🏆</span> Certificats
            </a>
          </div>
        <?php endif; ?>

        <div class="nav-section">
          <span class="nav-section-label">Compte</span>
          <a class="nav-item <?= str_contains($_SERVER['REQUEST_URI'], '/profile') ? 'active' : '' ?>"
             href="<?= APP_URL ?>/profile">
            <span class="nav-icon">👤</span> Mon profil
          </a>
          <a class="nav-item" href="<?= APP_URL ?>/auth/logout"
             data-confirm="Se déconnecter ?">
            <span class="nav-icon">🚪</span> Déconnexion
          </a>
        </div>

      <?php endif; ?>
    </nav>

    <?php if (!empty($user)): ?>
      <div class="sidebar-footer">
        <a class="user-pill" href="<?= APP_URL ?>/profile">
          <div class="avatar-circle"><?= mb_strtoupper(mb_substr($user['name'] ?? 'U', 0, 1)) ?></div>
          <div class="info">
            <div class="uname"><?= htmlspecialchars($user['name'] ?? '') ?></div>
            <div class="urole"><?= htmlspecialchars(ucfirst($user['role'] ?? '')) ?></div>
          </div>
        </a>
      </div>
    <?php endif; ?>
  </aside>

  <!-- ── Main Content ─────────────────────────────── -->
  <div class="main-content">

    <!-- Topbar -->
    <header class="topbar">
      <div class="topbar-left">
        <button class="menu-toggle" id="sidebarToggle" type="button" aria-label="Menu">☰</button>
        <span class="topbar-title"><?= isset($title) ? htmlspecialchars($title) : 'Weiirdoo LMS' ?></span>
      </div>
      <div class="topbar-right">
        <?php if (!empty($user)): ?>
          <span class="topbar-greeting hidden" style="display:flex;align-items:center">
            Bonjour,&nbsp;<strong><?= htmlspecialchars(explode(' ', $user['name'] ?? 'vous')[0]) ?></strong>
          </span>
        <?php endif; ?>
        <button class="theme-toggle" id="themeToggle" title="Changer le thème" type="button">🌙</button>
      </div>
    </header>

    <!-- Page Content -->
    <div class="page-body">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>
      <?php echo $content ?? ''; ?>
    </div>
  </div>
</div>

<!-- Sidebar overlay (mobile) -->
<div id="sidebarOverlay" class="sidebar-overlay"></div>

<!-- Mobile Bottom Navigation -->
<?php if (!empty($user)): ?>
<nav class="bottom-nav" aria-label="Navigation mobile">
  <?php if ($user['role'] === 'admin'): ?>
    <a class="bottom-nav-item" href="<?= APP_URL ?>/admin/dashboard">
      <span class="bn-icon">📊</span><span class="bn-label">Dashboard</span>
    </a>
    <a class="bottom-nav-item" href="<?= APP_URL ?>/admin/users">
      <span class="bn-icon">👥</span><span class="bn-label">Utilisateurs</span>
    </a>
    <a class="bottom-nav-item" href="<?= APP_URL ?>/admin/courses">
      <span class="bn-icon">📚</span><span class="bn-label">Formations</span>
    </a>
    <a class="bottom-nav-item" href="<?= APP_URL ?>/profile">
      <span class="bn-icon">👤</span><span class="bn-label">Profil</span>
    </a>
  <?php elseif ($user['role'] === 'formateur'): ?>
    <a class="bottom-nav-item" href="<?= APP_URL ?>/formateur/dashboard">
      <span class="bn-icon">📊</span><span class="bn-label">Dashboard</span>
    </a>
    <a class="bottom-nav-item" href="<?= APP_URL ?>/formateur/courses">
      <span class="bn-icon">📚</span><span class="bn-label">Cours</span>
    </a>
    <a class="bottom-nav-item" href="<?= APP_URL ?>/formateur/students">
      <span class="bn-icon">🎓</span><span class="bn-label">Stagiaires</span>
    </a>
    <a class="bottom-nav-item" href="<?= APP_URL ?>/profile">
      <span class="bn-icon">👤</span><span class="bn-label">Profil</span>
    </a>
  <?php else: ?>
    <a class="bottom-nav-item" href="<?= APP_URL ?>/stagiaire/dashboard">
      <span class="bn-icon">🏠</span><span class="bn-label">Accueil</span>
    </a>
    <a class="bottom-nav-item" href="<?= APP_URL ?>/stagiaire/courses">
      <span class="bn-icon">📖</span><span class="bn-label">Catalogue</span>
    </a>
    <a class="bottom-nav-item" href="<?= APP_URL ?>/stagiaire/certificates">
      <span class="bn-icon">🏆</span><span class="bn-label">Certificats</span>
    </a>
    <a class="bottom-nav-item" href="<?= APP_URL ?>/profile">
      <span class="bn-icon">👤</span><span class="bn-label">Profil</span>
    </a>
  <?php endif; ?>
</nav>
<?php endif; ?>

<script src="<?= APP_URL ?>/public/assets/js/app.js"></script>
</body>
</html>
