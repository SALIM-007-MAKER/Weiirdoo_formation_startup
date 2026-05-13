<?php $title = 'Connexion – Weiirdoo'; ?>
<div class="auth-page">
  <div class="auth-brand">
    <div class="auth-logo-big">🎓</div>
    <div class="auth-tagline">Weiirdoo</div>
    <div class="auth-sub">La plateforme de formation professionnelle en ligne.</div>
  </div>

  <div class="auth-panel">
    <div class="auth-form">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>

      <div class="auth-title">Connexion</div>
      <div class="auth-hint">Entrez vos identifiants pour accéder à votre espace.</div>

      <form method="POST" action="<?= APP_URL ?>/auth/login" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />

        <div class="form-group">
          <label class="form-label" for="email">Adresse e-mail</label>
          <input class="form-control" type="email" id="email" name="email"
                 placeholder="vous@exemple.com" required autocomplete="email" />
        </div>

        <div class="form-group">
          <label class="form-label" for="password">Mot de passe</label>
          <input class="form-control" type="password" id="password" name="password"
                 placeholder="••••••••" required autocomplete="current-password" />
        </div>

        <button class="btn btn-primary btn-block btn-lg" type="submit">Se connecter</button>
      </form>

      <div class="divider"><span>ou</span></div>

      <div class="text-center text-sm" style="color:var(--text-muted)">
        Pas encore de compte ?
        <a href="<?= APP_URL ?>/auth/register" style="color:var(--brand-dark);font-weight:600"> Créer un compte</a>
      </div>
      <div class="text-center mt-2 text-sm">
        <a href="<?= APP_URL ?>/auth/forgot" style="color:var(--text-muted)">Mot de passe oublié ?</a>
      </div>
    </div>
  </div>
</div>
