<?php $title = 'Admin – Utilisateurs'; ?>
<style>
.role-menu.open { display:block !important; }
</style>
<script>
document.addEventListener('click', function(e) {
  document.querySelectorAll('.role-menu.open').forEach(function(m) {
    if (!m.closest('.role-dropdown').contains(e.target)) m.classList.remove('open');
  });
});
</script>

<div class="flex-between mb-4">
  <h1>Utilisateurs</h1>
  <form method="GET" action="<?= APP_URL ?>/admin/users" class="flex flex-gap-2">
    <input class="form-control" type="search" name="search"
           placeholder="Rechercher…" value="<?= htmlspecialchars($search ?? '') ?>" />
    <button class="btn btn-secondary btn-sm" type="submit">Chercher</button>
    <?php if (!empty($search)): ?>
      <a class="btn btn-secondary btn-sm" href="<?= APP_URL ?>/admin/users">✕ Effacer</a>
    <?php endif; ?>
  </form>
</div>

<div class="card" style="padding:0">
  <div class="table-wrapper">
    <table>
      <thead>
        <tr>
          <th>#</th><th>Nom</th><th>Email</th><th>Rôle</th><th>Statut</th><th>Inscrit le</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (($users ?? []) as $u): ?>
          <tr>
            <td class="text-muted text-sm"><?= (int)$u['id'] ?></td>
            <td><strong><?= htmlspecialchars($u['name'] ?? '') ?></strong></td>
            <td class="text-sm text-muted"><?= htmlspecialchars($u['email'] ?? '') ?></td>
            <td>
              <span class="badge <?= $u['role'] === 'admin' ? 'badge-purple' : ($u['role'] === 'formateur' ? 'badge-blue' : 'badge-gray') ?>">
                <?= htmlspecialchars(ucfirst($u['role'] ?? '')) ?>
              </span>
            </td>
            <td>
              <span class="badge <?= $u['is_active'] ? 'badge-green' : 'badge-red' ?>">
                <?= $u['is_active'] ? 'Actif' : 'Inactif' ?>
              </span>
            </td>
            <td class="text-sm text-muted"><?= htmlspecialchars(date('d/m/Y', strtotime($u['created_at'] ?? 'now'))) ?></td>
            <td>
              <div class="flex flex-gap-2">
                <?php if ($u['role'] !== 'admin'): ?>
                  <!-- Toggle actif -->
                  <form method="POST" action="<?= APP_URL ?>/admin/users/toggle" style="display:inline">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />
                    <input type="hidden" name="id" value="<?= (int)$u['id'] ?>" />
                    <button class="btn btn-sm <?= $u['is_active'] ? 'btn-danger' : 'btn-success' ?>" type="submit">
                      <?= $u['is_active'] ? 'Désactiver' : 'Activer' ?>
                    </button>
                  </form>
                  <!-- Change rôle -->
                  <div class="role-dropdown" style="position:relative;display:inline-block">
                    <button type="button" class="btn btn-sm btn-secondary"
                            onclick="this.nextElementSibling.classList.toggle('open')"
                            style="display:flex;align-items:center;gap:4px">
                      ⚙ Rôle <span style="font-size:.65rem;opacity:.7">▼</span>
                    </button>
                    <div class="role-menu" style="display:none;position:absolute;top:calc(100% + 4px);left:0;z-index:200;background:var(--surface);border:1px solid var(--border);border-radius:8px;box-shadow:0 4px 16px rgba(0,0,0,.12);min-width:130px;overflow:hidden">
                      <?php foreach (['stagiaire','formateur','admin'] as $r): ?>
                        <form method="POST" action="<?= APP_URL ?>/admin/users/role">
                          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />
                          <input type="hidden" name="id" value="<?= (int)$u['id'] ?>" />
                          <input type="hidden" name="role" value="<?= $r ?>" />
                          <button type="submit" style="width:100%;padding:9px 14px;background:<?= $u['role'] === $r ? 'var(--brand-light)' : 'none' ?>;border:none;text-align:left;font-size:.85rem;font-weight:<?= $u['role'] === $r ? '700' : '400' ?>;color:var(--text);cursor:pointer;display:flex;align-items:center;gap:8px"
                                  onmouseover="this.style.background='var(--surface2)'" onmouseout="this.style.background='<?= $u['role'] === $r ? 'var(--brand-light)' : 'none' ?>'">
                            <?= $u['role'] === $r ? '✓ ' : '' ?><?= ucfirst($r) ?>
                          </button>
                        </form>
                      <?php endforeach; ?>
                    </div>
                  </div>
                  <!-- Supprimer -->
                  <form method="POST" action="<?= APP_URL ?>/admin/users/delete" style="display:inline"
                        onsubmit="return confirm('Supprimer cet utilisateur ?')">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />
                    <input type="hidden" name="id" value="<?= (int)$u['id'] ?>" />
                    <button class="btn btn-sm btn-danger" type="submit">🗑</button>
                  </form>
                <?php else: ?>
                  <span class="text-xs text-muted">Super-admin</span>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($users)): ?>
          <tr><td colspan="7" class="text-center text-muted">Aucun utilisateur trouvé.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if (!empty($pages) && $pages > 1): ?>
  <div class="pagination mt-4">
    <?php for ($p = 1; $p <= $pages; $p++): ?>
      <a class="page-btn <?= $p == ($page ?? 1) ? 'active' : '' ?>"
         href="<?= APP_URL ?>/admin/users?page=<?= $p ?><?= !empty($search) ? '&search='.urlencode($search) : '' ?>">
        <?= $p ?>
      </a>
    <?php endfor; ?>
  </div>
<?php endif; ?>
