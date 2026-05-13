<?php $title = 'Progression de ' . htmlspecialchars($student['name'] ?? ''); ?>

<div class="mb-4">
  <a class="text-sm text-muted" href="<?= APP_URL ?>/formateur/students">← Mes stagiaires</a>
  <h1 style="margin-top:4px">Progression de <?= htmlspecialchars($student['name'] ?? '') ?></h1>
  <div class="text-sm text-muted"><?= htmlspecialchars($student['email'] ?? '') ?></div>
</div>

<?php if (!empty($courses)): ?>
  <div style="display:flex;flex-direction:column;gap:12px">
    <?php foreach ($courses as $c): ?>
      <?php
        $total = (int)($c['total_lessons'] ?? 0);
        $done  = (int)($c['done_lessons'] ?? 0);
        $pct   = $total > 0 ? round($done / $total * 100) : 0;
      ?>
      <div class="card">
        <div class="flex-between mb-2">
          <div style="font-weight:700"><?= htmlspecialchars($c['title'] ?? '') ?></div>
          <span style="font-weight:800;font-size:1.1rem;color:<?= $pct >= 100 ? 'var(--success)' : 'var(--brand)' ?>">
            <?= $pct ?>%
          </span>
        </div>
        <div class="progress-bar mb-2">
          <div class="progress-fill" data-pct="<?= $pct ?>" style="width:<?= $pct ?>%"></div>
        </div>
        <div class="text-sm text-muted">
          <?= $done ?> / <?= $total ?> leçons terminées
          · Inscrit le <?= date('d/m/Y', strtotime($c['enrolled_at'] ?? 'now')) ?>
          <?php if ($pct >= 100): ?>
            · <span style="color:var(--success);font-weight:600">✅ Complété</span>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="card text-center text-muted">Ce stagiaire n'est inscrit à aucun de vos cours.</div>
<?php endif; ?>
