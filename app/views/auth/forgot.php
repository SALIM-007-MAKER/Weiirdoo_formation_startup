<?php $title = 'Mot de passe oublié – Weiirdoo LMS'; ?>
<div class="auth-page">
  <div class="auth-brand">
    <div class="auth-logo-big">🔒</div>
    <div class="auth-tagline">Réinitialisation</div>
    <div class="auth-sub">Nous vous enverrons un lien de réinitialisation.</div>
  </div>

  <div class="auth-panel">
    <div class="auth-form">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>

      <div class="auth-title">Mot de passe oublié</div>
      <div class="auth-hint">Entrez votre e-mail pour recevoir un lien de réinitialisation.</div>

      <form method="POST" action="<?= APP_URL ?>/auth/forgot" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />

        <div class="form-group">
          <label class="form-label" for="email">Adresse e-mail</label>
          <input class="form-control" type="email" id="email" name="email"
                 placeholder="vous@exemple.com" required autocomplete="email" />
        </div>

        <button class="btn btn-primary btn-block btn-lg" type="submit">Envoyer le lien</button>
      </form>

      <div class="divider"><span>ou</span></div>

      <div class="text-center text-sm">
        <a href="<?= APP_URL ?>/auth/login" style="color:var(--text-muted)">← Retour à la connexion</a>
      </div>
    </div>
  </div>
</div>
