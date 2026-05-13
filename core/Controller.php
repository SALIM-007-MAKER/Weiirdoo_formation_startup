<?php
abstract class Controller {

    protected function view(string $view, array $data = [], string $layout = 'main'): void {
        extract($data);
        $viewFile = __DIR__ . "/../app/views/$view.php";
        if (!file_exists($viewFile)) {
            die("View not found: $view");
        }
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        $layoutFile = __DIR__ . "/../app/views/layouts/$layout.php";
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    protected function json(mixed $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $url): void {
        header("Location: " . APP_URL . $url);
        exit;
    }

    protected function back(): void {
        $ref = $_SERVER['HTTP_REFERER'] ?? APP_URL . '/';
        // Validate referer is same origin
        if (!str_starts_with($ref, APP_URL)) {
            $ref = APP_URL . '/';
        }
        header("Location: $ref");
        exit;
    }

    protected function requireAuth(): void {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/auth/login');
        }
        // Enforce session lifetime
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_LIFETIME) {
            session_destroy();
            $this->redirect('/auth/login');
        }
        $_SESSION['last_activity'] = time();
    }

    protected function requireRole(string ...$roles): void {
        $this->requireAuth();
        if (!in_array($_SESSION['user_role'], $roles)) {
            $this->redirect('/errors/403');
        }
    }

    protected function flash(string $type, string $message, bool $html = false): void {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message, 'html' => $html];
    }

    protected function getFlash(): array|null {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    protected function sanitize(string $input): string {
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }

    protected function generateCsrfToken(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function validateCsrf(): void {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            $this->flash('error', 'Requête invalide (CSRF).');
            $this->redirect('/auth/login');
        }
    }

    protected function currentUser(): array|null {
        if (!isset($_SESSION['user_id'])) return null;
        return [
            'id'     => $_SESSION['user_id'],
            'name'   => $_SESSION['user_name'],
            'email'  => $_SESSION['user_email'],
            'role'   => $_SESSION['user_role'],
            'avatar' => $_SESSION['user_avatar'] ?? null,
        ];
    }

    protected function isPost(): bool {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function input(string $key, string $default = ''): string {
        return $this->sanitize($_POST[$key] ?? $default);
    }

    protected function safeHtml(string $input): string {
        $html = strip_tags($input, '<p><br><strong><em><u><s><ul><ol><li><h1><h2><h3><blockquote><pre><code><a>');
        // Restrict <a href> to http/https only — prevents javascript: and data: URIs
        return preg_replace_callback('/<a\b([^>]*)>/i', function ($m) {
            if (preg_match('/href=["\']([^"\']*)["\']/', $m[1], $h)) {
                $href = trim($h[1]);
                if (!preg_match('#^https?://#i', $href)) {
                    return '<a>';
                }
                return '<a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '" rel="noopener noreferrer">';
            }
            return '<a>';
        }, $html);
    }
}
