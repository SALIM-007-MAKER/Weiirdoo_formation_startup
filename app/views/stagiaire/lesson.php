<?php
$title = htmlspecialchars($lesson['title'] ?? 'Leçon');
$resources = [];
if (!empty($lesson['resources'])) {
    $resources = json_decode($lesson['resources'], true) ?: [];
}
?>

<div class="lesson-layout">
  <!-- Contenu principal -->
  <div class="lesson-main">
    <div class="mb-4">
      <a class="text-sm text-muted" href="<?= APP_URL ?>/stagiaire/courses/<?= (int)($course['id'] ?? 0) ?>">← Formation</a>
      <h1 style="margin-top:4px"><?= htmlspecialchars($lesson['title'] ?? '') ?></h1>
    </div>

    <?php if (!empty($progress)): ?>
      <div style="margin-bottom:16px">
        <div class="flex-between text-sm text-muted mb-1">
          <span>Progression de la formation</span>
          <span id="progressPct" style="font-weight:700;color:var(--brand)"><?= (int)($progress['percent'] ?? 0) ?>%</span>
        </div>
        <div class="progress-bar">
          <div class="progress-fill" id="progressFill"
               style="width:<?= (int)($progress['percent'] ?? 0) ?>%"></div>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($lesson['video_url'])): ?>
      <div class="video-container mb-4">
        <iframe
          src="<?= htmlspecialchars($lesson['video_url']) ?>"
          title="<?= htmlspecialchars($lesson['title'] ?? '') ?>"
          frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
          allowfullscreen>
        </iframe>
      </div>
    <?php else: ?>
      <div class="card mb-4" style="background:var(--surface2)">
        <div class="text-muted text-center" style="padding:2rem">Aucune vidéo pour cette leçon.</div>
      </div>
    <?php endif; ?>

    <?php if (!empty($lesson['content'])): ?>
      <div class="card mb-4">
        <div style="line-height:1.8;color:var(--text)">
          <?= strip_tags($lesson['content'] ?? '', '<p><br><strong><em><u><s><ul><ol><li><h1><h2><h3><blockquote><pre><code><a>') ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($resources)): ?>
      <div class="card mb-4">
        <div style="font-weight:700;margin-bottom:12px">Ressources</div>
        <div style="display:flex;flex-direction:column;gap:8px">
          <?php foreach ($resources as $r): ?>
            <a href="<?= htmlspecialchars($r['url'] ?? '') ?>"
               target="_blank" rel="noopener noreferrer"
               style="display:flex;align-items:center;gap:8px;padding:10px 14px;
                      border-radius:8px;border:1px solid var(--border);color:var(--text);
                      text-decoration:none;transition:background .15s"
               onmouseover="this.style.background='var(--surface2)'"
               onmouseout="this.style.background=''">
              <span style="font-size:1.1rem">📎</span>
              <span><?= htmlspecialchars($r['name'] ?? '') ?></span>
              <span style="margin-left:auto;font-size:.8rem;color:var(--text-muted)">↗</span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="flex-between">
      <?php if (!empty($lesson['completed'])): ?>
        <div class="flex flex-gap-2" style="align-items:center">
          <span style="color:var(--success);font-weight:700">✅ Leçon terminée</span>
        </div>
      <?php else: ?>
        <form method="POST" action="<?= APP_URL ?>/stagiaire/lessons/<?= (int)($lesson['id'] ?? 0) ?>/complete"
              id="completeForm">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />
          <button class="btn btn-primary" type="submit" id="completeBtn">
            ✓ Marquer comme terminée
          </button>
        </form>
      <?php endif; ?>
    </div>
  </div>

  <!-- Sidebar leçons -->
  <aside class="lesson-sidebar">
    <div style="padding:0 20px 12px;font-weight:700;font-size:.9rem;border-bottom:1px solid var(--border)">
      Contenu de la formation
    </div>
    <?php foreach (($allModules ?? []) as $m): ?>
      <div style="padding:12px 20px 4px">
        <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted)">
          <?= htmlspecialchars($m['title'] ?? '') ?>
        </div>
      </div>
      <?php foreach (($m['lessons'] ?? []) as $l): ?>
        <?php $isActive = ($l['id'] ?? 0) == ($lesson['id'] ?? -1); ?>
        <a class="lesson-item <?= $isActive ? 'active' : '' ?> <?= !empty($l['completed']) ? 'done' : '' ?>"
           href="<?= APP_URL ?>/stagiaire/lessons/<?= (int)$l['id'] ?>">
          <div class="check <?= !empty($l['completed']) ? 'done' : '' ?>">
            <?= !empty($l['completed']) ? '✓' : '' ?>
          </div>
          <span style="flex:1;line-height:1.3"><?= htmlspecialchars($l['title'] ?? '') ?></span>
          <?php if ($l['duration_min'] ?? 0): ?>
            <span style="font-size:.72rem;color:var(--text-muted)"><?= (int)$l['duration_min'] ?>min</span>
          <?php endif; ?>
        </a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </aside>
</div>

<script>
const completeForm = document.getElementById('completeForm');
if (completeForm) {
  completeForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('completeBtn');
    btn.disabled = true;
    btn.textContent = '⏳ En cours…';
    try {
      const res  = await fetch(completeForm.action, { method: 'POST', body: new FormData(completeForm) });
      const data = await res.json().catch(() => null);
      if (data && data.success) {
        if (data.redirect) {
          window.location.href = data.redirect;
          return;
        }
        // Update progress bar and label
        const pct   = data.percent || 0;
        const fill  = document.getElementById('progressFill');
        const label = document.getElementById('progressPct');
        if (fill)  fill.style.width = pct + '%';
        if (label) label.textContent = pct + '%';
        // Replace the button with a "done" message
        completeForm.replaceWith(
          Object.assign(document.createElement('div'), {
            innerHTML: '<span style="color:var(--success);font-weight:700">✅ Leçon terminée</span>',
          })
        );
        // Mark current item in sidebar as done
        const activeItem = document.querySelector('.lesson-item.active');
        if (activeItem) {
          activeItem.classList.add('done');
          const check = activeItem.querySelector('.check');
          if (check) { check.classList.add('done'); check.textContent = '✓'; }
        }
      } else {
        window.location.reload();
      }
    } catch (_) {
      window.location.reload();
    }
  });
}
</script>
