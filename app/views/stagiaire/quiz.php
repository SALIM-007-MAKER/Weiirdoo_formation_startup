<?php $title = 'Quiz – ' . htmlspecialchars($quiz['title'] ?? ''); ?>

<div class="mb-4">
  <h1>Quiz</h1>
</div>

<?php if (!empty($lastAttempt)): ?>
  <div class="card mb-4" style="border-left:4px solid <?= $lastAttempt['passed'] ? 'var(--success)' : 'var(--danger)' ?>">
    <div style="font-weight:700;margin-bottom:4px">
      Dernier résultat :
      <span style="color:<?= $lastAttempt['passed'] ? 'var(--success)' : 'var(--danger)' ?>">
        <?= number_format((float)$lastAttempt['score'], 1) ?>%
        <?= $lastAttempt['passed'] ? '✅ Réussi' : '❌ Échoué' ?>
      </span>
    </div>
    <div class="text-sm text-muted">Score requis : <?= (int)($quiz['passing_score'] ?? 70) ?>%</div>
  </div>
<?php endif; ?>

<?php if (empty($quiz) || empty($quiz['questions'])): ?>
  <div class="card text-center text-muted">
    <div>Aucune question dans ce quiz pour le moment.</div>
  </div>
<?php else: ?>
  <form class="card" method="POST" action="<?= APP_URL ?>/stagiaire/quizzes/<?= (int)($quiz['id'] ?? 0) ?>/submit">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />

    <div style="font-weight:700;font-size:1.1rem;margin-bottom:4px"><?= htmlspecialchars($quiz['title'] ?? '') ?></div>
    <div class="text-sm text-muted mb-4">Score minimum pour réussir : <?= (int)($quiz['passing_score'] ?? 70) ?>%</div>

    <?php foreach ($quiz['questions'] as $qi => $q): ?>
      <div style="margin-bottom:24px">
        <div style="font-weight:600;margin-bottom:10px">
          <?= $qi + 1 ?>. <?= htmlspecialchars($q['question'] ?? '') ?>
          <span class="badge badge-gray" style="margin-left:8px;font-size:.72rem"><?= (int)$q['points'] ?> pt<?= $q['points'] > 1 ? 's' : '' ?></span>
        </div>

        <?php if (in_array($q['type'] ?? 'qcm', ['qcm', 'true_false'])): ?>
          <?php foreach (($q['options'] ?? []) as $opt): ?>
            <div class="quiz-option">
              <input type="radio" name="answers[<?= (int)$q['id'] ?>]"
                     id="opt_<?= (int)$opt['id'] ?>"
                     value="<?= (int)$opt['id'] ?>" required />
              <label for="opt_<?= (int)$opt['id'] ?>"><?= htmlspecialchars($opt['option_text'] ?? '') ?></label>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <textarea class="form-control" name="answers[<?= (int)$q['id'] ?>]" rows="4"
                    placeholder="Votre réponse…" required></textarea>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>

    <button class="btn btn-primary btn-lg" type="submit">Soumettre mes réponses</button>
  </form>
<?php endif; ?>
