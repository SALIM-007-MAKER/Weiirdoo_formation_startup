<?php $title = 'Mon profil – Weiirdoo LMS'; ?>

<div class="flex-between mb-4">
  <h1>Mon profil</h1>
</div>

<div class="grid grid-2" style="max-width:800px">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Informations personnelles</div>
    </div>

    <form method="POST" action="<?= APP_URL ?>/profile" novalidate>
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />

      <div class="form-group">
        <label class="form-label">Nom complet</label>
        <input class="form-control" type="text" name="name"
               value="<?= htmlspecialchars($user['name'] ?? '') ?>" required minlength="2" />
      </div>

      <div class="form-group">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" disabled />
        <div class="form-hint">L'adresse e-mail ne peut pas être modifiée.</div>
      </div>

      <div class="form-group">
        <label class="form-label">Biographie</label>
        <textarea class="form-control" name="bio" rows="4"
                  placeholder="Présentez-vous en quelques mots…"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
      </div>

      <button class="btn btn-primary" type="submit">Enregistrer</button>
    </form>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="card-title">Changer le mot de passe</div>
    </div>

    <form method="POST" action="<?= APP_URL ?>/profile" novalidate>
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />
      <input type="hidden" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" />

      <div class="form-group">
        <label class="form-label">Nouveau mot de passe</label>
        <input class="form-control" type="password" name="password"
               placeholder="8 caractères minimum" minlength="8" autocomplete="new-password" />
        <div class="form-hint">Laissez vide pour ne pas modifier.</div>
      </div>

      <button class="btn btn-secondary" type="submit">Mettre à jour le mot de passe</button>
    </form>

    <div class="separator"></div>

    <div>
      <div class="text-sm text-muted">Rôle</div>
      <span class="badge badge-<?= $user['role'] === 'admin' ? 'purple' : ($user['role'] === 'formateur' ? 'blue' : 'gray') ?> mt-2">
        <?= htmlspecialchars(ucfirst($user['role'] ?? '')) ?>
      </span>
    </div>
  </div>
</div>
