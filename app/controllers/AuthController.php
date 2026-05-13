<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../core/Mailer.php';
require_once __DIR__ . '/../models/UserModel.php';

class AuthController extends Controller {

    private UserModel $users;
    private const MAX_LOGIN_ATTEMPTS = 5;
    private const LOCKOUT_SECONDS    = 15 * 60; // 15 minutes

    public function __construct() {
        $this->users = new UserModel();
    }

    // ── Login ─────────────────────────────────────────────────
    public function login(): void {
        if (isset($_SESSION['user_id'])) {
            $this->redirectByRole($_SESSION['user_role']);
        }
        $this->view('auth/login', [
            'flash' => $this->getFlash(),
            'csrf'  => $this->generateCsrfToken(),
        ], 'auth');
    }

    public function loginPost(): void {
        $this->validateCsrf();
        $email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            $this->flash('error', 'Veuillez remplir tous les champs.');
            $this->redirect('/auth/login');
        }

        // Rate limiting
        $attemptKey = 'login_attempts_' . md5($email);
        $lockKey    = 'login_locked_'   . md5($email);

        if (!empty($_SESSION[$lockKey]) && time() < $_SESSION[$lockKey]) {
            $remaining = (int)ceil(($_SESSION[$lockKey] - time()) / 60);
            $this->flash('error', "Trop de tentatives. Réessayez dans $remaining minute(s).");
            $this->redirect('/auth/login');
        }

        $user = $this->users->findByEmail($email);

        if (!$user || !$this->users->verifyPassword($password, $user['password'])) {
            $_SESSION[$attemptKey] = ($_SESSION[$attemptKey] ?? 0) + 1;
            if ($_SESSION[$attemptKey] >= self::MAX_LOGIN_ATTEMPTS) {
                $_SESSION[$lockKey] = time() + self::LOCKOUT_SECONDS;
                unset($_SESSION[$attemptKey]);
                $this->flash('error', 'Trop de tentatives échouées. Compte bloqué 15 minutes.');
            } else {
                $left = self::MAX_LOGIN_ATTEMPTS - $_SESSION[$attemptKey];
                $this->flash('error', "Email ou mot de passe incorrect. $left tentative(s) restante(s).");
            }
            $this->redirect('/auth/login');
        }

        if (!$user['is_active']) {
            $this->flash('error', 'Votre compte est désactivé. Contactez un administrateur.');
            $this->redirect('/auth/login');
        }

        // Clear rate limit counters on success
        unset($_SESSION[$attemptKey], $_SESSION[$lockKey]);

        $this->startSession($user);
        $this->redirectByRole($user['role']);
    }

    // ── Register ──────────────────────────────────────────────
    public function register(): void {
        if (isset($_SESSION['user_id'])) {
            $this->redirectByRole($_SESSION['user_role']);
        }
        $this->view('auth/register', [
            'flash' => $this->getFlash(),
            'csrf'  => $this->generateCsrfToken(),
        ], 'auth');
    }

    public function registerPost(): void {
        $this->validateCsrf();
        $name     = $this->input('name');
        $email    = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';
        $role     = 'stagiaire'; // Formateurs are created by admins only

        $errors = [];
        if (strlen($name) < 2)                             $errors[] = 'Le nom doit contenir au moins 2 caractères.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))    $errors[] = 'Adresse e-mail invalide.';
        if (strlen($password) < 8)                         $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        if ($password !== $confirm)                        $errors[] = 'Les mots de passe ne correspondent pas.';
        if ($this->users->findByEmail($email))             $errors[] = 'Cette adresse e-mail est déjà utilisée.';

        if ($errors) {
            $this->flash('error',
                '<ul style="margin:0;padding-left:1.2em">' .
                implode('', array_map(fn($e) => "<li>$e</li>", $errors)) .
                '</ul>',
                true
            );
            $this->redirect('/auth/register');
        }

        $id   = $this->users->createUser($name, $email, $password, $role);
        $user = $this->users->find($id);
        $this->startSession($user);
        $this->flash('success', 'Bienvenue sur Weiirdoo, ' . htmlspecialchars($name) . ' !');
        $this->redirectByRole($role);
    }

    // ── Logout ────────────────────────────────────────────────
    public function logout(): void {
        setcookie(session_name(), '', time() - 3600, '/', '', false, true);
        session_destroy();
        $this->redirect('/auth/login');
    }

    // ── Forgot password ───────────────────────────────────────
    public function forgot(): void {
        $this->view('auth/forgot', [
            'flash' => $this->getFlash(),
            'csrf'  => $this->generateCsrfToken(),
        ], 'auth');
    }

    public function forgotPost(): void {
        $this->validateCsrf();
        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $user  = $this->users->findByEmail($email);

        // Always show success to prevent email enumeration
        $this->flash('success', 'Si cet email existe, un lien de réinitialisation vous a été envoyé.');

        if ($user) {
            $token    = bin2hex(random_bytes(32));
            $this->users->setResetToken((int)$user['id'], $token);
            $resetUrl = APP_URL . '/auth/reset/' . $token;
            Mailer::resetPasswordEmail($user['email'], $user['name'], $resetUrl);
            // Dev (WAMP sans mail server) : le lien est loggé dans storage/mail_log/
        }
        $this->redirect('/auth/forgot');
    }

    // ── Reset password ────────────────────────────────────────
    public function resetPassword(string $token): void {
        $user = $this->users->findByResetToken($token);
        if (!$user) {
            $this->flash('error', 'Lien invalide ou expiré.');
            $this->redirect('/auth/forgot');
        }
        $this->view('auth/reset', [
            'flash' => $this->getFlash(),
            'csrf'  => $this->generateCsrfToken(),
            'token' => $token,
        ], 'auth');
    }

    public function resetPasswordPost(string $token): void {
        $this->validateCsrf();
        $user = $this->users->findByResetToken($token);
        if (!$user) {
            $this->flash('error', 'Lien invalide ou expiré.');
            $this->redirect('/auth/forgot');
        }
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['password_confirm'] ?? '';
        if (strlen($password) < 8) {
            $this->flash('error', 'Le mot de passe doit contenir au moins 8 caractères.');
            $this->redirect("/auth/reset/$token");
        }
        if ($password !== $confirm) {
            $this->flash('error', 'Les mots de passe ne correspondent pas.');
            $this->redirect("/auth/reset/$token");
        }
        $this->users->resetPassword((int)$user['id'], $password);
        $this->flash('success', 'Mot de passe réinitialisé avec succès. Vous pouvez vous connecter.');
        $this->redirect('/auth/login');
    }

    // ── Private helpers ───────────────────────────────────────
    private function startSession(array $user): void {
        session_regenerate_id(true);
        unset($_SESSION['csrf_token']); // Force a fresh CSRF token after auth state change
        $_SESSION['user_id']       = $user['id'];
        $_SESSION['user_name']     = $user['name'];
        $_SESSION['user_email']    = $user['email'];
        $_SESSION['user_role']     = $user['role'];
        $_SESSION['user_avatar']   = $user['avatar'];
        $_SESSION['last_activity'] = time();
    }

    private function redirectByRole(string $role): void {
        match ($role) {
            'admin'     => $this->redirect('/admin/dashboard'),
            'formateur' => $this->redirect('/formateur/dashboard'),
            default     => $this->redirect('/stagiaire/dashboard'),
        };
    }
}
