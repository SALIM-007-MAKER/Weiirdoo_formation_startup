<?php if (!empty($flash) && is_array($flash)):
  $type = htmlspecialchars($flash['type'] ?? 'info');
  $icons = ['success' => '✅', 'error' => '❌', 'info' => 'ℹ️', 'warning' => '⚠️'];
  $icon  = $icons[$flash['type'] ?? 'info'] ?? 'ℹ️';
?>
  <div class="alert alert-<?= $type ?>" role="alert">
    <span class="alert-icon"><?= $icon ?></span>
    <div style="flex:1">
      <?php if (!empty($flash['html'])): ?>
        <?= $flash['message'] ?>
      <?php else: ?>
        <?= htmlspecialchars($flash['message'] ?? '') ?>
      <?php endif; ?>
    </div>
    <button class="alert-close" type="button" aria-label="Fermer">✕</button>
  </div>
<?php endif; ?>
