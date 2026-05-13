<?php
$title    = 'Dashboard Admin';
$extraHead = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>';

$totalUsers    = (int)($userStats['total']      ?? 0);
$activeUsers   = (int)($userStats['active']     ?? 0);
$totalCourses  = (int)($courseStats['total']    ?? 0);
$pubCourses    = (int)($courseStats['published'] ?? 0);
$draftCourses  = (int)($courseStats['draft']    ?? 0);
$archCourses   = max(0, $totalCourses - $pubCourses - $draftCourses);
$nAdmins       = (int)($userStats['admins']     ?? 0);
$nFormateurs   = (int)($userStats['formateurs'] ?? 0);
$nStagiaires   = (int)($userStats['stagiaires'] ?? 0);
$nCerts        = (int)($totalCerts              ?? 0);
?>

<!-- Page Header -->
<div class="page-header">
  <div class="page-header-title">
    <h1>Dashboard Administration</h1>
    <p>Vue d'ensemble de la plateforme Weiirdoo LMS</p>
  </div>
  <div class="page-actions">
    <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/admin/users">
      👥 Gérer les utilisateurs
    </a>
  </div>
</div>

<!-- KPI Stats -->
<div class="grid grid-4 mb-6">
  <div class="stat-card yellow">
    <div class="stat-icon yellow">👥</div>
    <div class="stat-body">
      <div class="stat-value" data-count="<?= $totalUsers ?>"><?= $totalUsers ?></div>
      <div class="stat-label">Utilisateurs inscrits</div>
      <div class="stat-trend up">↑ <?= $activeUsers ?> actifs</div>
    </div>
  </div>
  <div class="stat-card blue">
    <div class="stat-icon blue">📚</div>
    <div class="stat-body">
      <div class="stat-value" data-count="<?= $totalCourses ?>"><?= $totalCourses ?></div>
      <div class="stat-label">Formations créées</div>
      <div class="stat-trend up">↑ <?= $pubCourses ?> publiées</div>
    </div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon green">🏆</div>
    <div class="stat-body">
      <div class="stat-value" data-count="<?= $nCerts ?>"><?= $nCerts ?></div>
      <div class="stat-label">Certificats délivrés</div>
      <div class="stat-trend flat">→ Cumulé</div>
    </div>
  </div>
  <div class="stat-card purple">
    <div class="stat-icon purple">🎓</div>
    <div class="stat-body">
      <div class="stat-value" data-count="<?= $nFormateurs ?>"><?= $nFormateurs ?></div>
      <div class="stat-label">Formateurs actifs</div>
      <div class="stat-trend flat">→ <?= $nStagiaires ?> stagiaires</div>
    </div>
  </div>
</div>

<!-- Charts Row -->
<div class="grid grid-2 mb-6" style="grid-template-columns: 1fr 340px">

  <!-- Bar Chart – Répartition formations -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">Répartition des formations</div>
      <span class="badge badge-blue"><?= $totalCourses ?> total</span>
    </div>
    <div class="chart-container" style="height:220px">
      <canvas id="coursesChart"></canvas>
    </div>
    <div class="chart-legend mt-3">
      <div class="chart-legend-item"><span class="chart-dot" style="background:#2563EB"></span>Publiées (<?= $pubCourses ?>)</div>
      <div class="chart-legend-item"><span class="chart-dot" style="background:#94A3B8"></span>Brouillons (<?= $draftCourses ?>)</div>
      <div class="chart-legend-item"><span class="chart-dot" style="background:#E2E8F0"></span>Archivées (<?= $archCourses ?>)</div>
    </div>
  </div>

  <!-- Donut – Répartition utilisateurs -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">Répartition utilisateurs</div>
    </div>
    <div class="chart-container flex-center" style="height:180px">
      <canvas id="usersDonut" style="max-width:180px"></canvas>
    </div>
    <div style="display:flex;flex-direction:column;gap:8px;margin-top:16px">
      <div class="flex-between text-sm">
        <span class="flex gap-2 items-center"><span class="chart-dot" style="background:#7C3AED"></span>Admins</span>
        <strong><?= $nAdmins ?></strong>
      </div>
      <div class="flex-between text-sm">
        <span class="flex gap-2 items-center"><span class="chart-dot" style="background:#2563EB"></span>Formateurs</span>
        <strong><?= $nFormateurs ?></strong>
      </div>
      <div class="flex-between text-sm">
        <span class="flex gap-2 items-center"><span class="chart-dot" style="background:#F4B400"></span>Stagiaires</span>
        <strong><?= $nStagiaires ?></strong>
      </div>
    </div>
  </div>
</div>

<!-- Tables Row -->
<div class="grid grid-2">

  <!-- Derniers utilisateurs -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">Derniers utilisateurs</div>
      <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/admin/users">Tout voir →</a>
    </div>
    <?php if (!empty($recentUsers)): ?>
      <div class="activity-feed">
        <?php foreach ($recentUsers as $ru): ?>
          <?php
            $roleColor = $ru['role'] === 'admin' ? '#7C3AED' : ($ru['role'] === 'formateur' ? '#2563EB' : '#F4B400');
            $roleEmoji = $ru['role'] === 'admin' ? '🛡️' : ($ru['role'] === 'formateur' ? '🎓' : '📖');
          ?>
          <div class="activity-item">
            <div class="activity-dot-wrap">
              <div class="activity-dot-icon" style="background:<?= $roleColor ?>22">
                <?= $roleEmoji ?>
              </div>
            </div>
            <div class="activity-body">
              <div class="activity-text">
                <strong><?= htmlspecialchars($ru['name'] ?? '') ?></strong>
                <span class="badge badge-<?= $ru['role'] === 'admin' ? 'purple' : ($ru['role'] === 'formateur' ? 'blue' : 'yellow') ?>" style="margin-left:6px">
                  <?= htmlspecialchars(ucfirst($ru['role'] ?? '')) ?>
                </span>
              </div>
              <div class="activity-time">
                <?= htmlspecialchars($ru['email'] ?? '') ?>
                · <?= $ru['is_active'] ? '<span style="color:var(--success)">Actif</span>' : '<span style="color:var(--danger)">Inactif</span>' ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <div class="empty-icon">👥</div>
        <div class="empty-title">Aucun utilisateur</div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Dernières formations -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">Dernières formations</div>
      <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/admin/courses">Tout voir →</a>
    </div>
    <?php if (!empty($recentCourses)): ?>
      <div style="display:flex;flex-direction:column;gap:8px">
        <?php foreach ($recentCourses as $rc): ?>
          <?php
            $statusBadge = $rc['status'] === 'published' ? 'green' : ($rc['status'] === 'archived' ? 'red' : 'gray');
            $statusLabel = ['published' => 'Publiée', 'archived' => 'Archivée', 'draft' => 'Brouillon'][$rc['status']] ?? $rc['status'];
          ?>
          <div class="course-row">
            <div class="course-row-thumb">📚</div>
            <div class="course-row-body">
              <div class="course-row-title"><?= htmlspecialchars($rc['title'] ?? '') ?></div>
              <div class="course-row-meta">par <?= htmlspecialchars($rc['formateur_name'] ?? '') ?></div>
            </div>
            <span class="badge badge-<?= $statusBadge ?>"><?= $statusLabel ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <div class="empty-icon">📚</div>
        <div class="empty-title">Aucune formation</div>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Chart.js init -->
<script>
(function() {
  const isDark = () => document.documentElement.getAttribute('data-theme') === 'dark';
  const gridColor = () => isDark() ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
  const textColor = () => isDark() ? '#94A3B8' : '#64748B';

  // Bar chart – formations
  const barCtx = document.getElementById('coursesChart');
  if (barCtx) {
    const barChart = new Chart(barCtx, {
      type: 'bar',
      data: {
        labels: ['Publiées', 'Brouillons', 'Archivées'],
        datasets: [{
          data: [<?= $pubCourses ?>, <?= $draftCourses ?>, <?= $archCourses ?>],
          backgroundColor: ['#2563EB', '#94A3B8', '#E2E8F0'],
          borderRadius: 8,
          borderSkipped: false,
          maxBarThickness: 60,
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ` ${ctx.parsed.y} formation${ctx.parsed.y !== 1 ? 's' : ''}` } } },
        scales: {
          x: { grid: { display: false }, ticks: { color: textColor(), font: { family: 'Inter', size: 12 } }, border: { display: false } },
          y: { grid: { color: gridColor() }, ticks: { color: textColor(), font: { family: 'Inter', size: 11 }, precision: 0 }, border: { display: false } }
        }
      }
    });

    // Re-render on theme change
    const observer = new MutationObserver(() => {
      barChart.options.scales.x.ticks.color = textColor();
      barChart.options.scales.y.ticks.color = textColor();
      barChart.options.scales.y.grid.color  = gridColor();
      barChart.update('none');
    });
    observer.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
  }

  // Donut – users
  const donutCtx = document.getElementById('usersDonut');
  if (donutCtx) {
    const total = <?= $nAdmins + $nFormateurs + $nStagiaires ?>;
    new Chart(donutCtx, {
      type: 'doughnut',
      data: {
        labels: ['Admins', 'Formateurs', 'Stagiaires'],
        datasets: [{
          data: [<?= $nAdmins ?>, <?= $nFormateurs ?>, <?= $nStagiaires ?>],
          backgroundColor: ['#7C3AED', '#2563EB', '#F4B400'],
          borderWidth: 0,
          hoverOffset: 6,
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: true,
        cutout: '68%',
        plugins: {
          legend: { display: false },
          tooltip: { callbacks: { label: ctx => ` ${ctx.label} : ${ctx.parsed} (${total > 0 ? Math.round(ctx.parsed/total*100) : 0}%)` } }
        }
      }
    });
  }
})();
</script>
