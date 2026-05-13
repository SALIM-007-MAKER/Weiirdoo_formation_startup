<?php $title = 'Mes formations'; ?>

<div class="flex-between mb-4">
  <h1>Mes formations</h1>
  <a class="btn btn-primary" href="<?= APP_URL ?>/formateur/courses/create">+ Nouvelle formation</a>
</div>

<?php if (!empty($courses)): ?>
  <div class="card" style="padding:0">
    <div class="table-wrapper">
      <table>
        <thead>
          <tr><th>Titre</th><th>Niveau</th><th>Étudiants</th><th>Statut</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($courses as $c): ?>
            <tr>
              <td><strong><?= htmlspecialchars($c['title'] ?? '') ?></strong></td>
              <td><span class="badge badge-gray"><?= htmlspecialchars(ucfirst($c['level'] ?? '')) ?></span></td>
              <td><?= (int)($c['student_count'] ?? 0) ?></td>
              <td>
                <span class="badge badge-<?= $c['status'] === 'published' ? 'green' : ($c['status'] === 'archived' ? 'red' : 'gray') ?>">
                  <?= htmlspecialchars($c['status'] ?? '') ?>
                </span>
              </td>
              <td>
                <div class="flex flex-gap-2">
                  <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/formateur/courses/<?= (int)$c['id'] ?>/edit">Éditer</a>
                  <a class="btn btn-primary btn-sm" href="<?= APP_URL ?>/formateur/courses/<?= (int)$c['id'] ?>/modules">Modules</a>
                  <form method="POST" action="<?= APP_URL ?>/formateur/courses/<?= (int)$c['id'] ?>/delete"
                        style="display:inline" onsubmit="return confirm('Supprimer cette formation ?')">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />
                    <button class="btn btn-danger btn-sm" type="submit">🗑</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php else: ?>
  <div class="card text-center text-muted">
    <div style="font-size:3rem;margin-bottom:1rem">📚</div>
    <div style="font-weight:600;color:var(--text);margin-bottom:6px">Aucune formation créée</div>
    <a class="btn btn-primary" href="<?= APP_URL ?>/formateur/courses/create">Créer ma première formation</a>
  </div>
<?php endif; ?>
