<?php $title = 'Leçons – ' . htmlspecialchars($module['title'] ?? ''); ?>

<link rel="stylesheet" href="https://cdn.quilljs.com/1.3.7/quill.snow.css">
<style>
  .ql-container { font-family: inherit; font-size: 15px; }
  .ql-editor { min-height: 140px; }
  .resource-row { display:flex; gap:8px; align-items:center; margin-bottom:8px; }
  .resource-row input { flex:1; }
</style>

<div class="flex-between mb-4">
  <div>
    <a class="text-sm text-muted" href="<?= APP_URL ?>/formateur/courses/<?= (int)($course['id'] ?? 0) ?>/modules">← Modules</a>
    <h1 style="margin-top:4px">Leçons · <?= htmlspecialchars($module['title'] ?? '') ?></h1>
  </div>
  <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/formateur/modules/<?= (int)($module['id'] ?? 0) ?>/quiz">
    📝 Quiz du module
  </a>
</div>

<div class="card mb-4">
  <div class="card-title mb-3">Ajouter une leçon</div>
  <form method="POST" action="<?= APP_URL ?>/formateur/modules/<?= (int)($module['id'] ?? 0) ?>/lessons"
        id="addLessonForm">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />

    <div class="form-group">
      <label class="form-label">Titre de la leçon</label>
      <input class="form-control" name="title" placeholder="Ex : Les fondamentaux" required />
    </div>

    <div class="form-group">
      <label class="form-label">Contenu</label>
      <div id="quillEditor"></div>
      <input type="hidden" name="content" id="contentInput" />
    </div>

    <div class="grid grid-2">
      <div class="form-group">
        <label class="form-label">URL vidéo</label>
        <input class="form-control" name="video_url" placeholder="https://youtube.com/embed/…" />
      </div>
      <div class="form-group">
        <label class="form-label">Plateforme</label>
        <select class="form-control" name="video_platform">
          <?php foreach (['youtube'=>'YouTube','vimeo'=>'Vimeo','cloudinary'=>'Cloudinary','other'=>'Autre'] as $k => $label): ?>
            <option value="<?= htmlspecialchars($k) ?>"><?= htmlspecialchars($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Durée estimée (minutes)</label>
      <input class="form-control" type="number" name="duration_min" min="0" value="0" style="width:120px" />
    </div>

    <div class="form-check mb-3">
      <input type="checkbox" id="is_preview" name="is_preview" value="1" />
      <label for="is_preview" class="form-label" style="margin:0">Leçon aperçu (accessible sans inscription)</label>
    </div>

    <!-- Ressources -->
    <div class="form-group">
      <label class="form-label">Ressources (liens / documents)</label>
      <div id="resourcesList"></div>
      <button type="button" class="btn btn-secondary btn-sm" onclick="addResource()">+ Ajouter une ressource</button>
    </div>

    <button class="btn btn-primary" type="submit">+ Ajouter la leçon</button>
  </form>
</div>

<?php if (!empty($lessons)): ?>
  <div style="display:flex;flex-direction:column;gap:8px">
    <?php foreach ($lessons as $i => $l): ?>
      <?php
        $lessonResources = [];
        if (!empty($l['resources'])) {
            $lessonResources = json_decode($l['resources'], true) ?: [];
        }
      ?>
      <div class="card" style="padding:14px">
        <div class="flex-between">
          <div>
            <span style="font-size:.78rem;color:var(--text-muted)">Leçon <?= $i + 1 ?></span>
            <div style="font-weight:600"><?= htmlspecialchars($l['title'] ?? '') ?></div>
            <div class="text-sm text-muted">
              <?= (int)($l['duration_min'] ?? 0) ?> min
              <?php if (!empty($l['is_preview'])): ?>
                · <span class="badge badge-yellow" style="font-size:.72rem">Aperçu libre</span>
              <?php endif; ?>
              <?php if (!empty($l['video_url'])): ?>
                · <span class="badge badge-blue" style="font-size:.72rem">Vidéo</span>
              <?php endif; ?>
              <?php if (!empty($lessonResources)): ?>
                · <span class="badge" style="font-size:.72rem;background:var(--surface2);color:var(--text-muted)">
                    <?= count($lessonResources) ?> ressource<?= count($lessonResources) > 1 ? 's' : '' ?>
                  </span>
              <?php endif; ?>
            </div>
          </div>
          <div class="flex flex-gap-2">
            <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/formateur/lessons/<?= (int)$l['id'] ?>/edit">Éditer</a>
            <form method="POST" action="<?= APP_URL ?>/formateur/lessons/<?= (int)$l['id'] ?>/delete"
                  style="display:inline" onsubmit="return confirm('Supprimer cette leçon ?')">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />
              <button class="btn btn-danger btn-sm" type="submit">🗑</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="text-muted text-center">Aucune leçon. Ajoutez la première ci-dessus.</div>
<?php endif; ?>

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

document.getElementById('addLessonForm').addEventListener('submit', () => {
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
