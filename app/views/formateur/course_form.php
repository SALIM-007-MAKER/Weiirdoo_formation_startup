<?php
$isEdit = isset($course) && $course;
$title  = $isEdit ? 'Éditer la formation' : 'Créer une formation';
$action = $isEdit
    ? APP_URL . '/formateur/courses/' . (int)$course['id'] . '/edit'
    : APP_URL . '/formateur/courses/create';
?>

<div class="mb-4">
  <a class="text-sm text-muted" href="<?= APP_URL ?>/formateur/courses">← Mes formations</a>
  <h1 style="margin-top:4px"><?= $title ?></h1>
</div>

<form class="card" method="POST" enctype="multipart/form-data" action="<?= $action ?>">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />

  <div class="form-group">
    <label class="form-label">Titre de la formation <span style="color:var(--danger)">*</span></label>
    <input class="form-control" name="title" value="<?= htmlspecialchars($course['title'] ?? '') ?>"
           placeholder="Ex: Introduction au PHP" required />
  </div>

  <div class="form-group">
    <label class="form-label">Description</label>
    <textarea class="form-control" name="description" rows="5"
              placeholder="Décrivez votre formation…"><?= htmlspecialchars($course['description'] ?? '') ?></textarea>
  </div>

  <div class="grid grid-3">
    <div class="form-group">
      <label class="form-label">Niveau</label>
      <select class="form-control" name="level">
        <?php foreach (['debutant' => 'Débutant', 'intermediaire' => 'Intermédiaire', 'avance' => 'Avancé'] as $k => $label): ?>
          <option value="<?= $k ?>" <?= (($course['level'] ?? 'debutant') === $k) ? 'selected' : '' ?>>
            <?= htmlspecialchars($label) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label class="form-label">Durée (heures)</label>
      <input class="form-control" type="number" step="0.5" min="0" name="duration_hours"
             value="<?= htmlspecialchars((string)($course['duration_hours'] ?? '0')) ?>" />
    </div>
    <div class="form-group">
      <label class="form-label">Statut</label>
      <select class="form-control" name="status">
        <?php foreach (['draft' => 'Brouillon', 'published' => 'Publié', 'archived' => 'Archivé'] as $k => $label): ?>
          <option value="<?= $k ?>" <?= (($course['status'] ?? 'draft') === $k) ? 'selected' : '' ?>>
            <?= htmlspecialchars($label) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="form-group">
    <label class="form-label">Miniature (JPG, PNG, WebP — max 5 Mo)</label>
    <input class="form-control" type="file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp" />
    <?php if (!empty($course['thumbnail'])): ?>
      <img src="<?= APP_URL ?>/public/uploads/<?= htmlspecialchars($course['thumbnail']) ?>"
           alt="Miniature actuelle"
           style="max-height:100px;margin-top:8px;border-radius:8px;border:1px solid var(--border)" />
    <?php endif; ?>
  </div>

  <div class="flex flex-gap-3">
    <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Mettre à jour' : 'Créer la formation' ?></button>
    <a class="btn btn-secondary" href="<?= APP_URL ?>/formateur/courses">Annuler</a>
  </div>
</form>
