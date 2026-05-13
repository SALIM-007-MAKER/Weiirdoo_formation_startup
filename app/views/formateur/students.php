<?php $title = 'Mes stagiaires'; ?>

<div class="flex-between mb-4">
  <h1>Mes stagiaires</h1>
  <span class="badge badge-gray"><?= count($students ?? []) ?> inscrit<?= count($students ?? []) > 1 ? 's' : '' ?></span>
</div>

<?php if (!empty($students)): ?>
  <div class="card" style="padding:0">
    <div class="table-wrapper">
      <table>
        <thead>
          <tr><th>Nom</th><th>Email</th><th>Formation</th><th>Inscrit le</th><th>Action</th></tr>
        </thead>
        <tbody>
          <?php foreach ($students as $s): ?>
            <tr>
              <td><strong><?= htmlspecialchars($s['name'] ?? '') ?></strong></td>
              <td class="text-sm text-muted"><?= htmlspecialchars($s['email'] ?? '') ?></td>
              <td class="text-sm"><?= htmlspecialchars($s['course_title'] ?? '') ?></td>
              <td class="text-sm text-muted"><?= date('d/m/Y', strtotime($s['enrolled_at'] ?? 'now')) ?></td>
              <td>
                <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/formateur/students/<?= (int)$s['id'] ?>">
                  Voir progression
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php else: ?>
  <div class="card text-center text-muted">
    <div style="font-size:3rem;margin-bottom:1rem">🎓</div>
    <div style="font-weight:600;color:var(--text);margin-bottom:6px">Aucun stagiaire inscrit</div>
    <div class="text-sm">Publiez vos formations pour attirer des stagiaires.</div>
  </div>
<?php endif; ?>
