<?php $title = htmlspecialchars($course['title'] ?? 'Formation'); ?>

<div class="mb-4">
  <a class="text-sm text-muted" href="<?= APP_URL ?>/stagiaire/courses">← Catalogue</a>
  <h1 style="margin-top:8px"><?= htmlspecialchars($course['title'] ?? '') ?></h1>
  <div class="text-sm text-muted">Par <?= htmlspecialchars($course['formateur_name'] ?? '') ?></div>
</div>

<?php if (!empty($enrolled) && !empty($progress)): ?>
  <div class="card mb-4">
    <div class="flex-between mb-2">
      <span style="font-weight:600">Progression</span>
      <span style="font-weight:700;color:var(--brand)"><?= (int)($progress['percent'] ?? 0) ?>%</span>
    </div>
    <div class="progress-bar">
      <div class="progress-fill" data-pct="<?= (int)($progress['percent'] ?? 0) ?>"
           style="width:<?= (int)($progress['percent'] ?? 0) ?>%"></div>
    </div>
    <div class="text-sm text-muted mt-2">
      <?= (int)($progress['completed'] ?? 0) ?> / <?= (int)($progress['total'] ?? 0) ?> leçons terminées
    </div>
  </div>
<?php endif; ?>

<?php if (!empty($course['description'])): ?>
  <div class="card mb-4">
    <div class="text-sm text-muted mb-1">Description</div>
    <div><?= htmlspecialchars($course['description'] ?? '') ?></div>
  </div>
<?php endif; ?>

<?php if (empty($enrolled)): ?>
  <div class="card mb-4" style="border:2px solid var(--brand)">
    <div style="font-weight:700;margin-bottom:8px">Rejoindre cette formation</div>
    <form method="POST" action="<?= APP_URL ?>/stagiaire/courses/<?= (int)$course['id'] ?>/enroll">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />
      <button class="btn btn-primary" type="submit">S'inscrire gratuitement</button>
    </form>
  </div>
<?php endif; ?>

<div style="display:flex;flex-direction:column;gap:12px">
  <?php foreach (($course['modules'] ?? []) as $mod): ?>
    <div class="card">
      <div style="font-weight:700;margin-bottom:12px">
        <?= htmlspecialchars($mod['title'] ?? '') ?>
        <span class="badge badge-gray" style="margin-left:8px"><?= (int)($mod['lesson_count'] ?? 0) ?> leçon<?= ($mod['lesson_count'] ?? 0) > 1 ? 's' : '' ?></span>
      </div>

      <?php if (!empty($mod['lessons'])): ?>
        <div style="display:flex;flex-direction:column;gap:6px">
          <?php foreach ($mod['lessons'] as $l): ?>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;border:1px solid var(--border);border-radius:8px">
              <div style="display:flex;align-items:center;gap:10px">
                <div class="check <?= !empty($l['completed']) ? 'done' : '' ?>">
                  <?= !empty($l['completed']) ? '✓' : '' ?>
                </div>
                <span style="font-size:.9rem;<?= !empty($l['completed']) ? 'color:var(--text-muted)' : '' ?>">
                  <?= htmlspecialchars($l['title'] ?? '') ?>
                </span>
              </div>
              <?php if (!empty($enrolled) || !empty($l['is_preview'])): ?>
                <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/stagiaire/lessons/<?= (int)$l['id'] ?>">
                  <?= !empty($l['is_preview']) ? '👁 Aperçu' : 'Ouvrir' ?>
                </a>
              <?php else: ?>
                <span class="badge badge-gray" style="font-size:.75rem">🔒 Inscrivez-vous</span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($mod['quiz'])): ?>
        <div class="mt-3">
          <a class="btn btn-secondary btn-sm"
             href="<?= APP_URL ?>/stagiaire/quizzes/<?= (int)$mod['quiz']['id'] ?>">
            📝 Quiz du module
          </a>
        </div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>
