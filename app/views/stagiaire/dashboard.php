<?php
$title = 'Mon espace';

$hour      = (int)date('G');
$greeting  = $hour < 12 ? 'Bonjour' : ($hour < 18 ? 'Bon après-midi' : 'Bonsoir');
$firstName = htmlspecialchars(explode(' ', $user['name'] ?? 'vous')[0]);

$totalEnrolled   = count($enrolled   ?? []);
$totalInProgress = count($inProgress ?? []);
$totalCompleted  = count($completed  ?? []);
$totalCerts      = count($certs      ?? []);

// Global progress pct
$totalLessons    = array_sum(array_column($enrolled ?? [], 'total_lessons'));
$doneLessons     = array_sum(array_column($enrolled ?? [], 'completed_lessons'));
$globalPct       = $totalLessons > 0 ? round($doneLessons / $totalLessons * 100) : 0;
?>

<!-- Welcome Banner -->
<div class="welcome-banner mb-6">
  <div class="welcome-text">
    <h2><?= $greeting ?>, <?= $firstName ?> ! 👋</h2>
    <p>Continuez votre progression et atteignez vos objectifs de formation.</p>
    <?php if ($totalCerts > 0): ?>
      <span class="welcome-badge">🏆 <?= $totalCerts ?> certificat<?= $totalCerts > 1 ? 's' : '' ?> obtenu<?= $totalCerts > 1 ? 's' : '' ?></span>
    <?php elseif ($totalEnrolled > 0): ?>
      <span class="welcome-badge">📈 <?= $globalPct ?>% de progression globale</span>
    <?php else: ?>
      <span class="welcome-badge">🚀 Commencez votre première formation</span>
    <?php endif; ?>
  </div>
  <div class="welcome-emoji">
    <?php if ($totalCompleted > 0): ?>🎓<?php elseif ($totalInProgress > 0): ?>📖<?php else: ?>✨<?php endif; ?>
  </div>
</div>

<!-- KPI Stats -->
<div class="grid grid-4 mb-6">
  <div class="stat-card yellow">
    <div class="stat-icon yellow">📚</div>
    <div class="stat-body">
      <div class="stat-value" data-count="<?= $totalEnrolled ?>"><?= $totalEnrolled ?></div>
      <div class="stat-label">Formations suivies</div>
    </div>
  </div>
  <div class="stat-card blue">
    <div class="stat-icon blue">⚡</div>
    <div class="stat-body">
      <div class="stat-value" data-count="<?= $totalInProgress ?>"><?= $totalInProgress ?></div>
      <div class="stat-label">En cours</div>
    </div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon green">✅</div>
    <div class="stat-body">
      <div class="stat-value" data-count="<?= $totalCompleted ?>"><?= $totalCompleted ?></div>
      <div class="stat-label">Terminées</div>
    </div>
  </div>
  <div class="stat-card purple">
    <div class="stat-icon purple">🏆</div>
    <div class="stat-body">
      <div class="stat-value" data-count="<?= $totalCerts ?>"><?= $totalCerts ?></div>
      <div class="stat-label">Certificats</div>
    </div>
  </div>
</div>

<!-- Main Grid -->
<div class="grid grid-2 mb-6" style="grid-template-columns: 1fr 280px">

  <!-- Formations en cours -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">Formations en cours</div>
      <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/stagiaire/courses">Catalogue →</a>
    </div>
    <?php if (!empty($inProgress)): ?>
      <div style="display:flex;flex-direction:column;gap:14px">
        <?php foreach ($inProgress as $c):
          $total = (int)($c['total_lessons'] ?? 0);
          $done  = (int)($c['completed_lessons'] ?? 0);
          $pct   = $total > 0 ? round($done / $total * 100) : 0;
          $color = $pct >= 75 ? 'green' : ($pct >= 40 ? 'blue' : '');
        ?>
          <div style="padding:14px;background:var(--surface2);border-radius:10px;border:1px solid var(--border)">
            <div class="flex-between mb-2">
              <div style="font-weight:700;font-size:.9rem;flex:1;min-width:0" class="truncate">
                <?= htmlspecialchars($c['title'] ?? '') ?>
              </div>
              <span style="font-size:.85rem;font-weight:800;color:var(--brand);margin-left:12px"><?= $pct ?>%</span>
            </div>
            <div class="progress-bar" style="height:7px;margin-bottom:10px">
              <div class="progress-fill <?= $color ?>" data-pct="<?= $pct ?>"></div>
            </div>
            <div class="flex-between">
              <span class="text-xs text-muted"><?= $done ?>/<?= $total ?> leçon<?= $total > 1 ? 's' : '' ?></span>
              <a class="btn btn-primary btn-sm" href="<?= APP_URL ?>/stagiaire/courses/<?= (int)$c['id'] ?>">Continuer</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <div class="empty-icon">📖</div>
        <div class="empty-title">Aucune formation en cours</div>
        <div class="empty-desc">Explorez le catalogue et inscrivez-vous à votre première formation.</div>
        <a class="btn btn-primary mt-3" href="<?= APP_URL ?>/stagiaire/courses">Voir le catalogue</a>
      </div>
    <?php endif; ?>
  </div>

  <!-- Progress Ring + Certificats -->
  <div style="display:flex;flex-direction:column;gap:20px">

    <!-- Ring de progression globale -->
    <?php if ($totalEnrolled > 0): ?>
    <div class="card text-center">
      <div class="card-title mb-4">Progression globale</div>
      <div class="progress-ring" data-pct="<?= $globalPct ?>" data-size="110" data-stroke="9" data-color="var(--brand)" style="margin:0 auto">
        <div class="progress-ring-text">
          <span class="progress-ring-pct">0%</span>
          <span class="progress-ring-sub"><?= $doneLessons ?>/<?= $totalLessons ?></span>
        </div>
      </div>
      <p class="text-sm text-muted mt-3">
        <?= $doneLessons ?> leçon<?= $doneLessons > 1 ? 's' : '' ?> terminée<?= $doneLessons > 1 ? 's' : '' ?>
      </p>
    </div>
    <?php endif; ?>

    <!-- Certificats récents -->
    <div class="card" style="flex:1">
      <div class="card-header">
        <div class="card-title">Certificats</div>
        <?php if ($totalCerts > 0): ?>
          <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/stagiaire/certificates">Voir</a>
        <?php endif; ?>
      </div>
      <?php if (!empty($certs)): ?>
        <div style="display:flex;flex-direction:column;gap:8px">
          <?php foreach (array_slice($certs, 0, 3) as $cert): ?>
            <div style="background:linear-gradient(135deg,var(--brand-light),rgba(244,180,0,.05));border:1px solid rgba(244,180,0,.25);border-radius:9px;padding:11px 13px">
              <div style="font-size:.85rem;font-weight:700;color:var(--text);margin-bottom:2px" class="truncate">
                <?= htmlspecialchars($cert['course_title'] ?? '') ?>
              </div>
              <div style="font-size:.72rem;color:var(--text-muted)">
                <?= date('d/m/Y', strtotime($cert['issued_at'] ?? 'now')) ?>
              </div>
              <a style="font-size:.72rem;font-weight:600;color:var(--brand);margin-top:4px;display:inline-block"
                 href="<?= APP_URL ?>/stagiaire/certificates/<?= (int)$cert['id'] ?>/download">
                ⬇ Télécharger PDF
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="empty-state" style="padding:24px 16px">
          <div class="empty-icon">🏆</div>
          <div class="empty-desc text-xs">Terminez une formation pour obtenir votre certificat.</div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Formations terminées -->
<?php if (!empty($completed)): ?>
<div class="card">
  <div class="card-header">
    <div class="card-title">Formations terminées ✅</div>
    <span class="badge badge-green"><?= count($completed) ?></span>
  </div>
  <div class="grid grid-auto" style="gap:12px">
    <?php foreach ($completed as $c): ?>
      <div style="background:var(--surface2);border-radius:10px;padding:14px;border:1px solid var(--border);border-left:4px solid var(--success)">
        <div style="font-weight:700;font-size:.9rem;margin-bottom:4px"><?= htmlspecialchars($c['title'] ?? '') ?></div>
        <div class="text-xs text-muted mb-3">
          Terminée le <?= $c['completed_at'] ? date('d/m/Y', strtotime($c['completed_at'])) : '—' ?>
        </div>
        <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/stagiaire/courses/<?= (int)$c['id'] ?>">Revoir</a>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>
