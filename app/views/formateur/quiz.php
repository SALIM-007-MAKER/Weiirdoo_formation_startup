<?php
$title       = 'Quiz – ' . htmlspecialchars($module['title'] ?? '');
$existingQs  = $quiz['questions'] ?? [];
$startIdx    = count($existingQs);
?>

<div class="flex-between mb-4">
  <div>
    <a class="text-sm text-muted" href="<?= APP_URL ?>/formateur/modules/<?= (int)($module['id'] ?? 0) ?>/lessons">← Leçons</a>
    <h1 style="margin-top:4px">Quiz · <?= htmlspecialchars($module['title'] ?? '') ?></h1>
  </div>
</div>

<form method="POST" action="<?= APP_URL ?>/formateur/modules/<?= (int)($module['id'] ?? 0) ?>/quiz"
      id="quizForm">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf ?? '') ?>" />

  <div class="card mb-4">
    <div class="grid grid-2">
      <div class="form-group" style="margin-bottom:0">
        <label class="form-label">Titre du quiz</label>
        <input class="form-control" name="title"
               value="<?= htmlspecialchars($quiz['title'] ?? 'Quiz du module') ?>" required />
      </div>
      <div class="form-group" style="margin-bottom:0">
        <label class="form-label">Score de passage (%)</label>
        <input class="form-control" type="number" name="passing_score" min="1" max="100"
               value="<?= (int)($quiz['passing_score'] ?? 70) ?>" style="width:120px" />
      </div>
    </div>
  </div>

  <!-- Questions existantes -->
  <div id="questionsContainer">
    <?php foreach ($existingQs as $qi => $q): ?>
      <div class="card mb-3 question-block" style="background:var(--surface2);position:relative">
        <div class="flex-between mb-3">
          <div style="font-weight:700">Question <?= $qi + 1 ?></div>
          <button type="button" class="btn btn-danger btn-sm" onclick="removeQuestion(this)">✕ Supprimer</button>
        </div>
        <div class="form-group">
          <label class="form-label">Énoncé <span style="color:var(--danger)">*</span></label>
          <textarea class="form-control" name="questions[<?= $qi ?>][question]" rows="2"><?= htmlspecialchars($q['question'] ?? '') ?></textarea>
        </div>
        <div class="grid grid-2">
          <div class="form-group">
            <label class="form-label">Type</label>
            <select class="form-control q-type" name="questions[<?= $qi ?>][type]" onchange="toggleOptions(this)">
              <?php foreach (['qcm' => 'QCM', 'true_false' => 'Vrai / Faux', 'open' => 'Réponse libre'] as $k => $label): ?>
                <option value="<?= $k ?>" <?= ($q['type'] ?? 'qcm') === $k ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Points</label>
            <input class="form-control" type="number" name="questions[<?= $qi ?>][points]"
                   min="1" value="<?= (int)($q['points'] ?? 1) ?>" style="width:100px" />
          </div>
        </div>
        <!-- Options pour QCM / Vrai-Faux -->
        <div class="options-block" <?= ($q['type'] ?? 'qcm') === 'open' ? 'style="display:none"' : '' ?>>
          <label class="form-label">Options <span class="text-xs text-muted">(cochez la bonne réponse)</span></label>
          <?php
            $opts = $q['options'] ?? [];
            // True/false: ensure exactly 2 options
            if (($q['type'] ?? 'qcm') === 'true_false') {
                while (count($opts) < 2) $opts[] = ['option_text' => ['Vrai', 'Faux'][count($opts)], 'is_correct' => 0];
                $opts = array_slice($opts, 0, 2);
            } else {
                while (count($opts) < 4) $opts[] = ['option_text' => '', 'is_correct' => 0];
            }
          ?>
          <?php foreach ($opts as $oi => $opt): ?>
            <div class="flex flex-gap-2" style="margin-bottom:6px;align-items:center">
              <input type="radio" name="questions[<?= $qi ?>][correct]"
                     value="<?= $oi ?>" <?= !empty($opt['is_correct']) ? 'checked' : '' ?> />
              <input class="form-control" name="questions[<?= $qi ?>][options][]"
                     value="<?= htmlspecialchars($opt['option_text'] ?? '') ?>"
                     placeholder="Option <?= $oi + 1 ?>…" />
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Actions -->
  <div class="flex flex-gap-3 mb-4">
    <button type="button" class="btn btn-secondary" onclick="addQuestion()">+ Ajouter une question</button>
  </div>

  <div class="card">
    <div class="flex flex-gap-3">
      <button class="btn btn-primary" type="submit">💾 Sauvegarder le quiz</button>
      <a class="btn btn-secondary" href="<?= APP_URL ?>/formateur/modules/<?= (int)($module['id'] ?? 0) ?>/lessons">Annuler</a>
    </div>
  </div>
</form>

<!-- Template (hidden) -->
<template id="questionTemplate">
  <div class="card mb-3 question-block" style="background:var(--surface2)">
    <div class="flex-between mb-3">
      <div class="q-num" style="font-weight:700">Question ?</div>
      <button type="button" class="btn btn-danger btn-sm" onclick="removeQuestion(this)">✕ Supprimer</button>
    </div>
    <div class="form-group">
      <label class="form-label">Énoncé <span style="color:var(--danger)">*</span></label>
      <textarea class="form-control q-question" rows="2" placeholder="Énoncé de la question…"></textarea>
    </div>
    <div class="grid grid-2">
      <div class="form-group">
        <label class="form-label">Type</label>
        <select class="form-control q-type" onchange="toggleOptions(this)">
          <option value="qcm">QCM</option>
          <option value="true_false">Vrai / Faux</option>
          <option value="open">Réponse libre</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Points</label>
        <input class="form-control q-points" type="number" min="1" value="1" style="width:100px" />
      </div>
    </div>
    <div class="options-block">
      <label class="form-label">Options <span class="text-xs text-muted">(cochez la bonne réponse)</span></label>
      <div class="options-list">
        <div class="flex flex-gap-2" style="margin-bottom:6px;align-items:center">
          <input type="radio" class="opt-radio" value="0" checked />
          <input class="form-control" placeholder="Option 1…" />
        </div>
        <div class="flex flex-gap-2" style="margin-bottom:6px;align-items:center">
          <input type="radio" class="opt-radio" value="1" />
          <input class="form-control" placeholder="Option 2…" />
        </div>
        <div class="flex flex-gap-2" style="margin-bottom:6px;align-items:center">
          <input type="radio" class="opt-radio" value="2" />
          <input class="form-control" placeholder="Option 3…" />
        </div>
        <div class="flex flex-gap-2" style="margin-bottom:6px;align-items:center">
          <input type="radio" class="opt-radio" value="3" />
          <input class="form-control" placeholder="Option 4…" />
        </div>
      </div>
    </div>
  </div>
</template>

<script>
let qIndex = <?= $startIdx ?>;

function addQuestion() {
  const tpl  = document.getElementById('questionTemplate');
  const node = tpl.content.cloneNode(true);
  const block = node.querySelector('.question-block');

  bindQuestion(block, qIndex);
  document.getElementById('questionsContainer').appendChild(block);
  block.querySelector('.q-question').focus();
  renumberQuestions();
  qIndex++;
}

function bindQuestion(block, idx) {
  block.querySelector('.q-question').name  = `questions[${idx}][question]`;
  block.querySelector('.q-type').name      = `questions[${idx}][type]`;
  block.querySelector('.q-points').name    = `questions[${idx}][points]`;

  block.querySelectorAll('.opt-radio').forEach(r => {
    r.name = `questions[${idx}][correct]`;
  });
  block.querySelectorAll('.options-list input[type="text"], .options-list .form-control:not([type])').forEach(inp => {
    inp.name = `questions[${idx}][options][]`;
  });

  // Also find all form-control inputs that are text inputs in options
  const optList = block.querySelector('.options-list');
  if (optList) {
    optList.querySelectorAll('.flex input:last-child').forEach(inp => {
      inp.name = `questions[${idx}][options][]`;
    });
  }
}

function removeQuestion(btn) {
  btn.closest('.question-block').remove();
  renumberQuestions();
}

function renumberQuestions() {
  document.querySelectorAll('#questionsContainer .question-block').forEach((block, i) => {
    const numEl = block.querySelector('.q-num');
    if (numEl) numEl.textContent = 'Question ' + (i + 1);
  });
}

function toggleOptions(select) {
  const block       = select.closest('.question-block');
  const optBlock    = block.querySelector('.options-block');
  const optList     = block.querySelector('.options-list');
  const type        = select.value;

  if (type === 'open') {
    optBlock.style.display = 'none';
    return;
  }
  optBlock.style.display = '';

  if (type === 'true_false' && optList) {
    // Keep only 2 options
    const rows = optList.querySelectorAll('.flex');
    rows.forEach((row, i) => {
      if (i >= 2) { row.remove(); return; }
      const textInput = row.querySelector('input:not([type="radio"])');
      if (textInput) textInput.placeholder = i === 0 ? 'Vrai' : 'Faux';
    });
  } else if (type === 'qcm' && optList) {
    // Ensure 4 options
    const rows = optList.querySelectorAll('.flex');
    const needed = 4 - rows.length;
    for (let i = 0; i < needed; i++) {
      const idx = rows.length + i;
      const row = document.createElement('div');
      row.className = 'flex flex-gap-2';
      row.style.marginBottom = '6px';
      row.style.alignItems = 'center';
      row.innerHTML = `
        <input type="radio" class="opt-radio" value="${idx}" />
        <input class="form-control" placeholder="Option ${idx + 1}…" />
      `;
      optList.appendChild(row);
    }
    // Re-bind names (parent block may already have correct idx)
    const blockIdx = select.name.match(/questions\[(\d+)\]/)?.[1];
    if (blockIdx !== undefined) {
      optList.querySelectorAll('.opt-radio').forEach(r => r.name = `questions[${blockIdx}][correct]`);
      optList.querySelectorAll('.flex input:last-child').forEach(inp => inp.name = `questions[${blockIdx}][options][]`);
    }
  }
}
</script>
