<?php $title = 'Modules – ' . htmlspecialchars($course['title'] ?? ''); ?>

<div class="flex-between mb-4">
  <div>
    <a class="text-sm text-muted" href="<?= APP_URL ?>/formateur/courses">← Formations</a>
    <h1 style="margin-top:4px">Modules · <?= htmlspecialchars($course['title'] ?? '') ?></h1>
  </div>
  <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/formateur/courses/<?= (int)$course['id'] ?>/edit">Éditer la formation</a>
</div>

<div class="card mb-4">
  <div class="card-title mb-3">Ajouter un module</div>
  <form method="POST" action="<?= APP_URL ?>/formateur/courses/<?= (int)$course['id'] ?>/modules">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />
    <div class="form-group">
      <label class="form-label">Titre du module</label>
      <input class="form-control" name="title" placeholder="Ex: Introduction aux bases" required />
    </div>
    <div class="form-group">
      <label class="form-label">Description (optionnel)</label>
      <textarea class="form-control" name="description" rows="2"></textarea>
    </div>
    <button class="btn btn-primary" type="submit">+ Ajouter le module</button>
  </form>
</div>

<?php if (!empty($modules)): ?>
  <div style="display:flex;flex-direction:column;gap:8px">
    <?php foreach ($modules as $i => $m): ?>
      <div class="card" style="padding:16px">
        <div class="flex-between">
          <div>
            <span style="font-weight:700;font-size:.8rem;color:var(--text-muted)">Module <?= $i + 1 ?></span>
            <div style="font-weight:600;font-size:1rem"><?= htmlspecialchars($m['title'] ?? '') ?></div>
            <?php if (!empty($m['description'])): ?>
              <div class="text-sm text-muted"><?= htmlspecialchars($m['description'] ?? '') ?></div>
            <?php endif; ?>
            <div class="text-sm text-muted mt-1">
              <?= (int)($m['lesson_count'] ?? 0) ?> leçon<?= ($m['lesson_count'] ?? 0) > 1 ? 's' : '' ?>
              · <?= (int)($m['quiz_count'] ?? 0) ?> quiz
            </div>
          </div>
          <div class="flex flex-gap-2">
            <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/formateur/modules/<?= (int)$m['id'] ?>/edit">Éditer</a>
            <a class="btn btn-primary btn-sm" href="<?= APP_URL ?>/formateur/modules/<?= (int)$m['id'] ?>/lessons">Leçons</a>
            <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/formateur/modules/<?= (int)$m['id'] ?>/quiz">Quiz</a>
            <form method="POST" action="<?= APP_URL ?>/formateur/modules/<?= (int)$m['id'] ?>/delete"
                  style="display:inline" onsubmit="return confirm('Supprimer ce module ?')">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />
              <button class="btn btn-danger btn-sm" type="submit">🗑</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="text-muted text-center">Aucun module. Ajoutez le premier ci-dessus.</div>
<?php endif; ?>
