<?php $title = 'Nouveau mot de passe – Weiirdoo LMS'; ?>
<div class="auth-page">
  <div class="auth-brand">
    <div class="auth-logo-big">🔑</div>
    <div class="auth-tagline">Nouveau mot de passe</div>
    <div class="auth-sub">Choisissez un mot de passe sécurisé d'au moins 8 caractères.</div>
  </div>

  <div class="auth-panel">
    <div class="auth-form">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>

      <div class="auth-title">Réinitialiser le mot de passe</div>
      <div class="auth-hint">Saisissez votre nouveau mot de passe ci-dessous.</div>

      <form method="POST" action="<?= APP_URL ?>/auth/reset/<?= urlencode($token ?? '') ?>" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />

        <div class="form-group">
          <label class="form-label" for="password">Nouveau mot de passe</label>
          <input class="form-control" type="password" id="password" name="password"
                 placeholder="8 caractères minimum" required minlength="8"
                 autocomplete="new-password" />
        </div>

        <div class="form-group">
          <label class="form-label" for="password_confirm">Confirmer le mot de passe</label>
          <input class="form-control" type="password" id="password_confirm" name="password_confirm"
                 placeholder="Répétez votre mot de passe" required autocomplete="new-password" />
        </div>

        <button class="btn btn-primary btn-block btn-lg" type="submit">Enregistrer le mot de passe</button>
      </form>

      <div class="divider"><span>ou</span></div>

      <div class="text-center text-sm">
        <a href="<?= APP_URL ?>/auth/login" style="color:var(--text-muted)">← Retour à la connexion</a>
      </div>
    </div>
  </div>
</div>
