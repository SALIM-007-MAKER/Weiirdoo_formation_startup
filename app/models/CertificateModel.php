<?php
require_once __DIR__ . '/../../core/Model.php';

class CertificateModel extends Model {
    protected string $table = 'certificates';

    public function getByUser(int $userId): array {
        return $this->query(
            "SELECT cert.*, c.title AS course_title, u.name AS student_name
             FROM certificates cert
             JOIN courses c ON c.id = cert.course_id
             JOIN users u ON u.id = cert.user_id
             WHERE cert.user_id = ?
             ORDER BY cert.issued_at DESC",
            [$userId]
        );
    }

    public function findById(int $id): array|false {
        return $this->queryOne(
            "SELECT cert.*, c.title AS course_title, u.name AS student_name, uf.name AS formateur_name
             FROM certificates cert
             JOIN courses c ON c.id = cert.course_id
             JOIN users u ON u.id = cert.user_id
             JOIN users uf ON uf.id = c.formateur_id
             WHERE cert.id = ?",
            [$id]
        );
    }

    public function findByCode(string $code): array|false {
        return $this->queryOne(
            "SELECT cert.*, c.title AS course_title, u.name AS student_name,
                    uf.name AS formateur_name
             FROM certificates cert
             JOIN courses c ON c.id = cert.course_id
             JOIN users u ON u.id = cert.user_id
             JOIN users uf ON uf.id = c.formateur_id
             WHERE cert.verify_code = ?",
            [$code]
        );
    }

    public function issue(int $userId, int $courseId): array {
        $existing = $this->queryOne(
            "SELECT * FROM certificates WHERE user_id = ? AND course_id = ?",
            [$userId, $courseId]
        );
        if ($existing) return $existing;

        $code     = bin2hex(random_bytes(16));
        $issuedAt = date('Y-m-d H:i:s');
        $hash     = hash_hmac('sha256', $code . '|' . $userId . '|' . $courseId . '|' . $issuedAt, APP_SECRET);

        $id = $this->insert([
            'user_id'        => $userId,
            'course_id'      => $courseId,
            'verify_code'    => $code,
            'integrity_hash' => $hash,
            'issued_at'      => $issuedAt,
            'pdf_path'       => null,
        ]);

        return $this->find($id);
    }

    public function verifyIntegrity(array $cert): bool {
        if (empty($cert['integrity_hash'])) return false;
        $expected = hash_hmac('sha256',
            $cert['verify_code'] . '|' . $cert['user_id'] . '|' . $cert['course_id'] . '|' . $cert['issued_at'],
            APP_SECRET
        );
        return hash_equals($expected, (string)$cert['integrity_hash']);
    }

    public function setPdfPath(int $certificateId, string $pdfPath): void {
        $this->execute(
            "UPDATE certificates SET pdf_path = ? WHERE id = ?",
            [$pdfPath, $certificateId]
        );
    }

    public function getTotal(): int {
        return $this->count();
    }
}

