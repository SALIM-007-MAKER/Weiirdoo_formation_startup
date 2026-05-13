<?php $title = 'Mes certificats'; ?>

<div class="flex-between mb-4">
  <h1>Mes certificats</h1>
</div>

<?php if (!empty($certs)): ?>
  <div style="display:flex;flex-direction:column;gap:12px">
    <?php foreach ($certs as $cert): ?>
      <div class="card" style="padding:18px">
        <div class="flex-between">
          <div>
            <div style="font-weight:700;color:var(--text)"><?= htmlspecialchars($cert['course_title'] ?? '') ?></div>
            <div class="text-sm text-muted mt-1">
              Délivré le <?= htmlspecialchars(date('d/m/Y', strtotime($cert['issued_at'] ?? 'now'))) ?>
            </div>
            <div class="text-xs text-muted mt-1">
              Code : <code style="background:var(--surface2);padding:2px 6px;border-radius:4px"><?= htmlspecialchars($cert['verify_code'] ?? '') ?></code>
            </div>
          </div>
          <div style="display:flex;gap:8px;flex-shrink:0">
            <a class="btn btn-secondary btn-sm"
               href="<?= APP_URL ?>/verify/<?= urlencode($cert['verify_code'] ?? '') ?>"
               target="_blank">
              🔍 Vérifier
            </a>
            <a class="btn btn-primary btn-sm"
               href="<?= APP_URL ?>/stagiaire/certificates/<?= (int)$cert['id'] ?>/download">
              ⬇ Télécharger PDF
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="card text-center text-muted">
    <div style="font-size:3rem;margin-bottom:1rem">🏆</div>
    <div style="font-weight:600;color:var(--text);margin-bottom:6px">Pas encore de certificat</div>
    <div class="text-sm">Terminez une formation pour obtenir votre certificat.</div>
    <a class="btn btn-primary mt-4" href="<?= APP_URL ?>/stagiaire/courses">Voir le catalogue</a>
  </div>
<?php endif; ?>
