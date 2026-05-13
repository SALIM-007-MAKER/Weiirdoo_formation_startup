<?php $title = 'Modifier le module'; ?>

<div class="mb-4">
  <a class="text-sm text-muted" href="<?= APP_URL ?>/formateur/courses/<?= (int)($course['id'] ?? 0) ?>/modules">← Modules</a>
  <h1 style="margin-top:4px">Modifier le module</h1>
</div>

<form class="card" method="POST" action="<?= APP_URL ?>/formateur/modules/<?= (int)($module['id'] ?? 0) ?>/edit">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />

  <div class="form-group">
    <label class="form-label">Titre <span style="color:var(--danger)">*</span></label>
    <input class="form-control" name="title" value="<?= htmlspecialchars($module['title'] ?? '') ?>" required />
  </div>
  <div class="form-group">
    <label class="form-label">Description (optionnel)</label>
    <textarea class="form-control" name="description" rows="3"><?= htmlspecialchars($module['description'] ?? '') ?></textarea>
  </div>

  <div class="flex flex-gap-3">
    <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
    <a class="btn btn-secondary" href="<?= APP_URL ?>/formateur/courses/<?= (int)($course['id'] ?? 0) ?>/modules">Annuler</a>
  </div>
</form>
