<?php
$title = 'Modifier la leçon';
$resources = [];
if (!empty($lesson['resources'])) {
    $resources = json_decode($lesson['resources'], true) ?: [];
}
?>

<link rel="stylesheet" href="https://cdn.quilljs.com/1.3.7/quill.snow.css">
<style>
  .ql-container { font-family: inherit; font-size: 15px; }
  .ql-editor { min-height: 160px; }
  .resource-row { display:flex; gap:8px; align-items:center; margin-bottom:8px; }
  .resource-row input { flex:1; }
</style>

<div class="mb-4">
  <a class="text-sm text-muted" href="<?= APP_URL ?>/formateur/modules/<?= (int)($module['id'] ?? 0) ?>/lessons">← Leçons</a>
  <h1 style="margin-top:4px">Modifier la leçon</h1>
</div>

<form class="card" method="POST" action="<?= APP_URL ?>/formateur/lessons/<?= (int)($lesson['id'] ?? 0) ?>/edit"
      id="lessonForm">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />

  <div class="form-group">
    <label class="form-label">Titre <span style="color:var(--danger)">*</span></label>
    <input class="form-control" name="title" value="<?= htmlspecialchars($lesson['title'] ?? '') ?>" required />
  </div>

  <div class="form-group">
    <label class="form-label">Contenu</label>
    <div id="quillEditor"><?= $lesson['content'] ?? '' ?></div>
    <input type="hidden" name="content" id="contentInput" value="<?= htmlspecialchars($lesson['content'] ?? '') ?>" />
  </div>

  <div class="grid grid-2">
    <div class="form-group">
      <label class="form-label">URL vidéo</label>
      <input class="form-control" name="video_url" value="<?= htmlspecialchars($lesson['video_url'] ?? '') ?>"
             placeholder="https://youtube.com/embed/…" />
    </div>
    <div class="form-group">
      <label class="form-label">Plateforme</label>
      <select class="form-control" name="video_platform">
        <?php $current = $lesson['video_platform'] ?? 'youtube'; ?>
        <?php foreach (['youtube' => 'YouTube', 'vimeo' => 'Vimeo', 'cloudinary' => 'Cloudinary', 'other' => 'Autre'] as $k => $label): ?>
          <option value="<?= $k ?>" <?= ($current === $k) ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="form-group">
    <label class="form-label">Durée (minutes)</label>
    <input class="form-control" type="number" name="duration_min" min="0"
           value="<?= (int)($lesson['duration_min'] ?? 0) ?>" style="width:120px" />
  </div>

  <div class="form-check mb-4">
    <input type="checkbox" id="is_preview" name="is_preview" value="1"
           <?= !empty($lesson['is_preview']) ? 'checked' : '' ?> />
    <label class="form-label" for="is_preview" style="margin:0">Leçon aperçu (accessible sans inscription)</label>
  </div>

  <!-- Ressources -->
  <div class="form-group">
    <label class="form-label">Ressources (liens / documents)</label>
    <div id="resourcesList">
      <?php foreach ($resources as $r): ?>
        <div class="resource-row">
          <input class="form-control" name="resource_name[]" placeholder="Nom du document"
                 value="<?= htmlspecialchars($r['name'] ?? '') ?>" />
          <input class="form-control" name="resource_url[]" placeholder="https://…"
                 value="<?= htmlspecialchars($r['url'] ?? '') ?>" />
          <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove()">✕</button>
        </div>
      <?php endforeach; ?>
    </div>
    <button type="button" class="btn btn-secondary btn-sm" onclick="addResource()">+ Ajouter une ressource</button>
  </div>

  <div class="flex flex-gap-3">
    <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
    <a class="btn btn-secondary" href="<?= APP_URL ?>/formateur/modules/<?= (int)($module['id'] ?? 0) ?>/lessons">Annuler</a>
  </div>
</form>

<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script>
const quill = new Quill('#quillEditor', {
  theme: 'snow',
  placeholder: 'Rédigez le contenu de la leçon…',
  modules: {
    toolbar: [
      [{ header: [2, 3, false] }],
      ['bold', 'italic', 'underline', 'strike'],
      ['blockquote', 'code-block'],
      [{ list: 'ordered' }, { list: 'bullet' }],
      ['link'],
      ['clean'],
    ],
  },
});

document.getElementById('lessonForm').addEventListener('submit', () => {
  document.getElementById('contentInput').value = quill.root.innerHTML;
});

function addResource() {
  const row = document.createElement('div');
  row.className = 'resource-row';
  row.innerHTML = `
    <input class="form-control" name="resource_name[]" placeholder="Nom du document" />
    <input class="form-control" name="resource_url[]"  placeholder="https://…" />
    <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove()">✕</button>
  `;
  document.getElementById('resourcesList').appendChild(row);
  row.querySelector('input').focus();
}
</script>
