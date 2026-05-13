<?php
require_once __DIR__ . '/../../core/Model.php';

class UserModel extends Model {
    protected string $table = 'users';

    public function findByEmail(string $email): array|false {
        return $this->queryOne("SELECT * FROM users WHERE email = ? LIMIT 1", [$email]);
    }

    public function createUser(string $name, string $email, string $password, string $role = 'stagiaire'): int {
        return $this->insert([
            'name'     => $name,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role'     => $role,
        ]);
    }

    public function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    public function setResetToken(int $userId, string $token): void {
        $this->update($userId, [
            'reset_token'   => $token,
            'reset_expires' => date('Y-m-d H:i:s', strtotime('+1 hour')),
        ]);
    }

    public function findByResetToken(string $token): array|false {
        return $this->queryOne(
            "SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1",
            [$token]
        );
    }

    public function resetPassword(int $userId, string $newPassword): void {
        $this->update($userId, [
            'password'     => password_hash($newPassword, PASSWORD_BCRYPT),
            'reset_token'  => null,
            'reset_expires'=> null,
        ]);
    }

    public function getStats(): array {
        $total      = $this->count();
        $admins     = $this->count('role = ?', ['admin']);
        $formateurs = $this->count('role = ?', ['formateur']);
        $stagiaires = $this->count('role = ?', ['stagiaire']);
        $active     = $this->count('is_active = 1');
        return compact('total','admins','formateurs','stagiaires','active');
    }

    public function getAllPaginated(int $page = 1, int $perPage = 20, string $search = ''): array {
        $offset = ($page - 1) * $perPage;
        $where  = $search ? "WHERE name LIKE ? OR email LIKE ?" : '';
        $params = $search ? ["%$search%", "%$search%"] : [];

        $users = $this->query(
            "SELECT * FROM users $where ORDER BY created_at DESC LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $offset])
        );
        $total = $this->count(str_replace('WHERE ', '', $where) ?: '1=1', $params);
        return ['users' => $users, 'total' => $total, 'pages' => ceil($total / $perPage)];
    }
}
