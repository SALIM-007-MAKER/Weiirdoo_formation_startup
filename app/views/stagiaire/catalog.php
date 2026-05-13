<?php $title = 'Catalogue des formations'; ?>

<div class="flex-between mb-4">
  <h1>Catalogue des formations</h1>
  <span class="badge badge-gray"><?= (int)($total ?? 0) ?> formation<?= ($total ?? 0) > 1 ? 's' : '' ?></span>
</div>

<div style="display:flex;flex-direction:column;gap:12px">
  <?php foreach (($courses ?? []) as $c): ?>
    <div class="card" style="padding:18px">
      <div class="flex-between flex-gap-3">
        <div style="flex:1;min-width:0">
          <div style="font-weight:700;font-size:1.05rem;color:var(--text);margin-bottom:4px">
            <?= htmlspecialchars($c['title'] ?? '') ?>
          </div>
          <div class="text-sm text-muted" style="margin-bottom:6px">
            Par <strong><?= htmlspecialchars($c['formateur_name'] ?? '') ?></strong>
            · Niveau : <?= htmlspecialchars(ucfirst($c['level'] ?? '')) ?>
            · <?= htmlspecialchars((string)($c['duration_hours'] ?? 0)) ?>h
            · <?= (int)($c['student_count'] ?? 0) ?> étudiant<?= ($c['student_count'] ?? 0) > 1 ? 's' : '' ?>
          </div>
          <?php if (!empty($c['description'])): ?>
            <div class="text-sm text-muted"><?= htmlspecialchars(mb_strimwidth($c['description'], 0, 140, '…')) ?></div>
          <?php endif; ?>
        </div>
        <div style="flex-shrink:0;display:flex;gap:8px;align-items:center">
          <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/stagiaire/courses/<?= (int)$c['id'] ?>">
            Voir
          </a>
          <?php if (!empty($c['enrolled'])): ?>
            <a class="btn btn-primary btn-sm" href="<?= APP_URL ?>/stagiaire/courses/<?= (int)$c['id'] ?>">
              Continuer
            </a>
          <?php else: ?>
            <form method="POST" action="<?= APP_URL ?>/stagiaire/courses/<?= (int)$c['id'] ?>/enroll">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />
              <button class="btn btn-primary btn-sm" type="submit">S'inscrire</button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <?php if (empty($courses)): ?>
    <div class="card text-center text-muted">Aucune formation publiée pour l'instant.</div>
  <?php endif; ?>
</div>

<?php if (!empty($pages) && $pages > 1):
  $baseUrl = APP_URL . '/stagiaire/courses';
  require __DIR__ . '/../partials/pagination.php';
endif; ?>
