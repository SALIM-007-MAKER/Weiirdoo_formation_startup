<?php
if (empty($pages) || (int)$pages <= 1) return;
$page    = (int)($page ?? 1);
$baseUrl = $baseUrl ?? APP_URL . $_SERVER['SCRIPT_NAME'];
?>
<div class="pagination">
  <?php if ($page > 1): ?>
    <a class="page-btn" href="<?= htmlspecialchars($baseUrl) ?>?page=<?= $page - 1 ?>">← Précédent</a>
  <?php endif; ?>

  <?php for ($p = max(1,$page-2); $p <= min($pages,$page+2); $p++): ?>
    <a class="page-btn <?= $p === $page ? 'active' : '' ?>"
       href="<?= htmlspecialchars($baseUrl) ?>?page=<?= $p ?>"><?= $p ?></a>
  <?php endfor; ?>

  <?php if ($page < $pages): ?>
    <a class="page-btn" href="<?= htmlspecialchars($baseUrl) ?>?page=<?= $page + 1 ?>">Suivant →</a>
  <?php endif; ?>
</div>
