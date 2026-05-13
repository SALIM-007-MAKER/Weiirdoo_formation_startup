<?php
$title = 'Dashboard Formateur';

$firstName = htmlspecialchars(explode(' ', $user['name'] ?? 'vous')[0]);
$hour      = (int)date('G');
$greeting  = $hour < 12 ? 'Bonjour' : ($hour < 18 ? 'Bon après-midi' : 'Bonsoir');

$totalCourses    = count($courses ?? []);
$publishedCourses = array_filter($courses ?? [], fn($c) => $c['status'] === 'published');
$draftCourses     = array_filter($courses ?? [], fn($c) => $c['status'] === 'draft');
$nPublished = count($publishedCourses);
$nDraft     = count($draftCourses);
$nStudents  = (int)($totalStudents ?? 0);

// Top 5 par inscriptions
$topCourses = $courses ?? [];
usort($topCourses, fn($a, $b) => (int)($b['student_count'] ?? 0) - (int)($a['student_count'] ?? 0));
$topCourses = array_slice($topCourses, 0, 5);
$maxStudents = max(1, (int)($topCourses[0]['student_count'] ?? 1));
?>

<!-- Welcome Banner -->
<div class="welcome-banner mb-6">
  <div class="welcome-text">
    <h2><?= $greeting ?>, <?= $firstName ?> !</h2>
    <p>Gérez vos formations et suivez la progression de vos stagiaires.</p>
    <span class="welcome-badge">
      <?php if ($nPublished > 0): ?>
        🚀 <?= $nPublished ?> formation<?= $nPublished > 1 ? 's' : '' ?> en ligne
      <?php else: ?>
        📝 Aucune formation publiée
      <?php endif; ?>
    </span>
  </div>
  <div class="welcome-emoji">🏫</div>
</div>

<!-- KPI Stats -->
<div class="grid grid-4 mb-6">
  <div class="stat-card yellow">
    <div class="stat-icon yellow">📚</div>
    <div class="stat-body">
      <div class="stat-value" data-count="<?= $totalCourses ?>"><?= $totalCourses ?></div>
      <div class="stat-label">Formations créées</div>
    </div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon green">✅</div>
    <div class="stat-body">
      <div class="stat-value" data-count="<?= $nPublished ?>"><?= $nPublished ?></div>
      <div class="stat-label">Publiées</div>
    </div>
  </div>
  <div class="stat-card blue">
    <div class="stat-icon blue">🎓</div>
    <div class="stat-body">
      <div class="stat-value" data-count="<?= $nStudents ?>"><?= $nStudents ?></div>
      <div class="stat-label">Stagiaires inscrits</div>
    </div>
  </div>
  <div class="stat-card purple">
    <div class="stat-icon purple">📝</div>
    <div class="stat-body">
      <div class="stat-value" data-count="<?= $nDraft ?>"><?= $nDraft ?></div>
      <div class="stat-label">Brouillons</div>
    </div>
  </div>
</div>

<div class="grid grid-2 mb-6" style="grid-template-columns: 1fr 300px">

  <!-- Top formations par inscriptions -->
  <div class="card">
    <div class="card-header">
      <div class="card-title">Top formations par inscriptions</div>
      <a class="btn btn-primary btn-sm" href="<?= APP_URL ?>/formateur/courses/create">+ Nouvelle</a>
    </div>
    <?php if (!empty($topCourses)): ?>
      <div style="display:flex;flex-direction:column;gap:12px">
        <?php foreach ($topCourses as $i => $c):
          $sc = (int)($c['student_count'] ?? 0);
          $pct = $maxStudents > 0 ? round($sc / $maxStudents * 100) : 0;
          $statusColor = $c['status'] === 'published' ? 'green' : 'gray';
        ?>
          <div>
            <div class="flex-between mb-1">
              <div style="display:flex;align-items:center;gap:8px;flex:1;min-width:0">
                <span style="font-size:.75rem;font-weight:800;color:var(--text-subtle);width:18px;flex-shrink:0">#<?= $i+1 ?></span>
                <span style="font-size:.88rem;font-weight:600" class="truncate"><?= htmlspecialchars($c['title'] ?? '') ?></span>
                <span class="badge badge-<?= $statusColor ?>" style="flex-shrink:0">
                  <?= $c['status'] === 'published' ? 'Publiée' : 'Draft' ?>
                </span>
              </div>
              <span style="font-size:.85rem;font-weight:700;color:var(--brand);margin-left:10px;flex-shrink:0">
                <?= $sc ?> 🎓
              </span>
            </div>
            <div class="progress-bar" style="height:5px">
              <div class="progress-fill" data-pct="<?= $pct ?>"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <div class="empty-icon">📚</div>
        <div class="empty-title">Aucune formation</div>
        <div class="empty-desc">Créez votre première formation pour commencer à enseigner.</div>
        <a class="btn btn-primary mt-3" href="<?= APP_URL ?>/formateur/courses/create">Créer une formation</a>
      </div>
    <?php endif; ?>
  </div>

  <!-- Actions rapides + Status -->
  <div style="display:flex;flex-direction:column;gap:16px">

    <!-- Actions rapides -->
    <div class="card">
      <div class="card-title mb-4">Actions rapides</div>
      <div style="display:flex;flex-direction:column;gap:8px">
        <a class="btn btn-primary btn-block" href="<?= APP_URL ?>/formateur/courses/create">
          📚 Nouvelle formation
        </a>
        <a class="btn btn-secondary btn-block" href="<?= APP_URL ?>/formateur/courses">
          📋 Gérer mes formations
        </a>
        <a class="btn btn-secondary btn-block" href="<?= APP_URL ?>/formateur/students">
          👥 Voir mes stagiaires
        </a>
      </div>
    </div>

    <!-- Répartition statut -->
    <div class="card" style="flex:1">
      <div class="card-title mb-4">Statut des formations</div>
      <div style="display:flex;flex-direction:column;gap:10px">
        <div>
          <div class="flex-between mb-1">
            <span class="text-sm text-muted">Publiées</span>
            <span class="text-sm fw-700 text-success"><?= $nPublished ?></span>
          </div>
          <div class="progress-bar" style="height:6px">
            <div class="progress-fill green" data-pct="<?= $totalCourses > 0 ? round($nPublished/$totalCourses*100) : 0 ?>"></div>
          </div>
        </div>
        <div>
          <div class="flex-between mb-1">
            <span class="text-sm text-muted">Brouillons</span>
            <span class="text-sm fw-700"><?= $nDraft ?></span>
          </div>
          <div class="progress-bar" style="height:6px">
            <div class="progress-fill blue" data-pct="<?= $totalCourses > 0 ? round($nDraft/$totalCourses*100) : 0 ?>"></div>
          </div>
        </div>
        <?php $nArch = $totalCourses - $nPublished - $nDraft; ?>
        <?php if ($nArch > 0): ?>
        <div>
          <div class="flex-between mb-1">
            <span class="text-sm text-muted">Archivées</span>
            <span class="text-sm fw-700"><?= $nArch ?></span>
          </div>
          <div class="progress-bar" style="height:6px">
            <div class="progress-fill" style="background:var(--text-subtle)" data-pct="<?= round($nArch/$totalCourses*100) ?>"></div>
          </div>
        </div>
        <?php endif; ?>
        <?php if ($totalCourses === 0): ?>
          <p class="text-sm text-muted text-center">Aucune formation créée.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Liste complète formations -->
<?php if (!empty($courses) && count($courses) > 5): ?>
<div class="card">
  <div class="card-header">
    <div class="card-title">Toutes mes formations</div>
    <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/formateur/courses">Gérer →</a>
  </div>
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>Formation</th>
          <th>Statut</th>
          <th>Stagiaires</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($courses as $c): ?>
          <tr>
            <td style="font-weight:600"><?= htmlspecialchars($c['title'] ?? '') ?></td>
            <td>
              <span class="badge badge-<?= $c['status'] === 'published' ? 'green' : ($c['status'] === 'archived' ? 'red' : 'gray') ?>">
                <?= htmlspecialchars($c['status'] ?? '') ?>
              </span>
            </td>
            <td><?= (int)($c['student_count'] ?? 0) ?></td>
            <td>
              <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/formateur/courses/<?= (int)$c['id'] ?>/modules">Gérer</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>
