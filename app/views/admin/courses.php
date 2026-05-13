<?php $title = 'Admin – Formations'; ?>

<div class="flex-between mb-4">
  <h1>Formations</h1>
  <span class="badge badge-gray"><?= (int)($total ?? 0) ?> au total</span>
</div>

<div class="card" style="padding:0">
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>#</th><th>Titre</th><th>Formateur</th><th>Niveau</th><th>Étudiants</th><th>Statut</th><th>Date</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (($courses ?? []) as $c): ?>
          <tr>
            <td class="text-muted text-sm"><?= (int)$c['id'] ?></td>
            <td><strong><?= htmlspecialchars($c['title'] ?? '') ?></strong></td>
            <td class="text-sm text-muted"><?= htmlspecialchars($c['formateur_name'] ?? '') ?></td>
            <td>
              <span class="badge badge-gray"><?= htmlspecialchars($c['level'] ?? '') ?></span>
            </td>
            <td><?= (int)($c['student_count'] ?? 0) ?></td>
            <td>
              <?php
                $statusBadge = match($c['status'] ?? 'draft') {
                  'published' => 'badge-green',
                  'archived'  => 'badge-red',
                  default     => 'badge-gray',
                };
              ?>
              <span class="badge <?= $statusBadge ?>">
                <?= htmlspecialchars($c['status'] ?? '') ?>
              </span>
            </td>
            <td class="text-sm text-muted"><?= htmlspecialchars(date('d/m/Y', strtotime($c['created_at'] ?? 'now'))) ?></td>
            <td>
              <form method="POST" action="<?= APP_URL ?>/admin/courses/toggle" style="display:inline">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />
                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>" />
                <button class="btn btn-sm <?= $c['status'] === 'archived' ? 'btn-success' : 'btn-danger' ?>" type="submit">
                  <?= $c['status'] === 'archived' ? '✓ Publier' : '✕ Archiver' ?>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($courses)): ?>
          <tr><td colspan="8" class="text-center text-muted">Aucune formation.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if (!empty($pages) && $pages > 1): ?>
  <div class="pagination mt-4">
    <?php for ($p = 1; $p <= $pages; $p++): ?>
      <a class="page-btn <?= $p == ($page ?? 1) ? 'active' : '' ?>"
         href="<?= APP_URL ?>/admin/courses?page=<?= $p ?>">
        <?= $p ?>
      </a>
    <?php endfor; ?>
  </div>
<?php endif; ?>
