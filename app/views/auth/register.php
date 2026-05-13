<?php $title = 'Inscription – Weiirdoo LMS'; ?>
<div class="auth-page">
  <div class="auth-brand">
    <div class="auth-logo-big">🎓</div>
    <div class="auth-tagline">Weiirdoo LMS</div>
    <div class="auth-sub">Rejoignez la communauté apprenante Weiirdoo.</div>
  </div>

  <div class="auth-panel">
    <div class="auth-form">
      <?php require __DIR__ . '/../partials/alerts.php'; ?>

      <div class="auth-title">Créer un compte</div>
      <div class="auth-hint">Renseignez vos informations pour vous inscrire.</div>

      <form method="POST" action="<?= APP_URL ?>/auth/register" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />

        <div class="form-group">
          <label class="form-label" for="name">Nom complet</label>
          <input class="form-control" type="text" id="name" name="name"
                 placeholder="Prénom Nom" required minlength="2" autocomplete="name" />
        </div>

        <div class="form-group">
          <label class="form-label" for="email">Adresse e-mail</label>
          <input class="form-control" type="email" id="email" name="email"
                 placeholder="vous@exemple.com" required autocomplete="email" />
        </div>

        <div class="form-group">
          <label class="form-label" for="password">Mot de passe</label>
          <input class="form-control" type="password" id="password" name="password"
                 placeholder="8 caractères minimum" required minlength="8" autocomplete="new-password" />
        </div>

        <div class="form-group">
          <label class="form-label" for="password_confirm">Confirmer le mot de passe</label>
          <input class="form-control" type="password" id="password_confirm" name="password_confirm"
                 placeholder="Répétez votre mot de passe" required autocomplete="new-password" />
        </div>

        <div class="form-group">
          <label class="form-label" for="role">Je suis</label>
          <select class="form-control" id="role" name="role">
            <option value="stagiaire">Stagiaire / Apprenant</option>
            <option value="formateur">Formateur</option>
          </select>
        </div>

        <button class="btn btn-primary btn-block btn-lg" type="submit">Créer mon compte</button>
      </form>

      <div class="divider"><span>ou</span></div>

      <div class="text-center text-sm" style="color:var(--text-muted)">
        Déjà inscrit ?
        <a href="<?= APP_URL ?>/auth/login" style="color:var(--brand-dark);font-weight:600"> Se connecter</a>
      </div>
    </div>
  </div>
</div>
