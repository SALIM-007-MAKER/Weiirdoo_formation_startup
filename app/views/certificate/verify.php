<?php
$title      = 'Vérification du certificat – Weiirdoo LMS';
$verifyCode = htmlspecialchars((string)($code ?? ($cert['verify_code'] ?? '')));
$isValid    = !empty($cert) && is_array($cert) && !empty($cert['verify_code']);
$hashOk     = false;

if ($isValid && isset($certs)) {
    $hashOk = $certs->verifyIntegrity($cert);
}
?>

<div style="max-width:680px;margin:48px auto;padding:0 1rem;">

  <!-- En-tête -->
  <div style="background:#1E3A5F;border-radius:16px 16px 0 0;padding:28px 32px;text-align:center;">
    <div style="font-size:1.8rem;font-weight:800;color:#F4B400;letter-spacing:-.5px">Weiirdoo LMS</div>
    <div style="color:#CBD5E1;font-size:.9rem;margin-top:4px">Vérification de certificat</div>
  </div>

  <?php if ($isValid): ?>
    <div style="background:#fff;border:1px solid #E2E8F0;border-top:none;border-radius:0 0 16px 16px;padding:32px;">

      <!-- Statut principal -->
      <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;">
        <div style="font-size:3rem;line-height:1">✅</div>
        <div>
          <div style="font-size:1.3rem;font-weight:800;color:#111827">Certificat valide</div>
          <div style="font-size:.85rem;color:#6B7280;margin-top:2px">
            Code : <code style="background:#F1F5F9;padding:2px 8px;border-radius:4px;font-size:.85rem"><?= $verifyCode ?></code>
          </div>
        </div>
      </div>

      <!-- Intégrité -->
      <div style="display:flex;align-items:center;gap:10px;padding:12px 16px;border-radius:10px;margin-bottom:24px;
                  background:<?= $hashOk ? '#DCFCE7' : '#FEF3C7' ?>;
                  border:1px solid <?= $hashOk ? '#86EFAC' : '#FDE68A' ?>">
        <span style="font-size:1.2rem"><?= $hashOk ? '🔒' : '⚠️' ?></span>
        <div>
          <div style="font-weight:700;color:<?= $hashOk ? '#15803D' : '#92400E' ?>;font-size:.9rem">
            <?= $hashOk ? 'Hash d\'intégrité vérifié' : 'Hash d\'intégrité non disponible' ?>
          </div>
          <div style="font-size:.78rem;color:<?= $hashOk ? '#166534' : '#78350F' ?>">
            <?= $hashOk
              ? 'La signature cryptographique HMAC-SHA256 de ce certificat est authentique.'
              : 'Ce certificat a été émis avant la mise en place de la signature cryptographique.' ?>
          </div>
        </div>
      </div>

      <!-- Données du certificat -->
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
        <div style="background:#F9FAFB;border-radius:10px;padding:16px;">
          <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:#6B7280;margin-bottom:4px">Titulaire</div>
          <div style="font-weight:700;color:#111827"><?= htmlspecialchars((string)($cert['student_name'] ?? '')) ?></div>
        </div>
        <div style="background:#F9FAFB;border-radius:10px;padding:16px;">
          <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:#6B7280;margin-bottom:4px">Formation</div>
          <div style="font-weight:700;color:#111827"><?= htmlspecialchars((string)($cert['course_title'] ?? '')) ?></div>
        </div>
        <div style="background:#F9FAFB;border-radius:10px;padding:16px;">
          <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:#6B7280;margin-bottom:4px">Formateur</div>
          <div style="font-weight:700;color:#111827"><?= htmlspecialchars((string)($cert['formateur_name'] ?? '')) ?></div>
        </div>
        <div style="background:#F9FAFB;border-radius:10px;padding:16px;">
          <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.08em;color:#6B7280;margin-bottom:4px">Délivré le</div>
          <div style="font-weight:700;color:#111827">
            <?= !empty($cert['issued_at']) ? date('d/m/Y', strtotime((string)$cert['issued_at'])) : '—' ?>
          </div>
        </div>
      </div>

      <a style="display:inline-block;background:#1E3A5F;color:#fff;padding:11px 24px;border-radius:8px;
                text-decoration:none;font-weight:600;font-size:.9rem"
         href="<?= APP_URL ?>/">← Retour à l'accueil</a>
    </div>

  <?php else: ?>
    <div style="background:#fff;border:1px solid #E2E8F0;border-top:none;border-radius:0 0 16px 16px;padding:32px;text-align:center;">
      <div style="font-size:3rem;margin-bottom:16px">❌</div>
      <div style="font-size:1.2rem;font-weight:700;color:#111827;margin-bottom:8px">Certificat introuvable</div>
      <div style="color:#6B7280;margin-bottom:8px">
        Code : <code style="background:#F1F5F9;padding:2px 8px;border-radius:4px"><?= $verifyCode ?></code>
      </div>
      <div style="color:#6B7280;font-size:.9rem;margin-bottom:24px">
        Aucun certificat ne correspond à ce code de vérification.
      </div>
      <a style="display:inline-block;background:#1E3A5F;color:#fff;padding:11px 24px;border-radius:8px;
                text-decoration:none;font-weight:600;font-size:.9rem"
         href="<?= APP_URL ?>/">← Retour à l'accueil</a>
    </div>
  <?php endif; ?>
</div>
