<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/CourseModel.php';
require_once __DIR__ . '/../models/CertificateModel.php';

class AdminController extends Controller {
    private UserModel $users;
    private CourseModel $courses;
    private CertificateModel $certs;

    public function __construct() {
        $this->users   = new UserModel();
        $this->courses = new CourseModel();
        $this->certs   = new CertificateModel();
    }

    public function dashboard(): void {
        $this->requireRole('admin');
        $userStats    = $this->users->getStats();
        $courseStats  = $this->courses->getStats();
        $totalCerts   = $this->certs->getTotal();
        $recentUsers  = $this->users->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 8");
        $recentCourses = $this->courses->query(
            "SELECT c.*, u.name AS formateur_name FROM courses c JOIN users u ON u.id = c.formateur_id ORDER BY c.created_at DESC LIMIT 6"
        );
        $this->view('admin/dashboard', [
            'user' => $this->currentUser(), 'userStats' => $userStats,
            'courseStats' => $courseStats, 'totalCerts' => $totalCerts,
            'recentUsers' => $recentUsers, 'recentCourses' => $recentCourses,
            'flash' => $this->getFlash(),
        ]);
    }

    public function users(): void {
        $this->requireRole('admin');
        $page   = max(1, (int)($_GET['page'] ?? 1));
        $search = $this->sanitize($_GET['search'] ?? '');
        $data   = $this->users->getAllPaginated($page, 20, $search);
        $this->view('admin/users', [
            'user' => $this->currentUser(), 'users' => $data['users'],
            'total' => $data['total'], 'pages' => $data['pages'],
            'page' => $page, 'search' => $search,
            'flash' => $this->getFlash(), 'csrf' => $this->generateCsrfToken(),
        ]);
    }

    public function toggleUser(): void {
        $this->requireRole('admin');
        $this->validateCsrf();
        $id   = (int)($_POST['id'] ?? 0);
        $u    = $this->users->find($id);
        if ($u && $u['role'] !== 'admin') {
            $this->users->update($id, ['is_active' => $u['is_active'] ? 0 : 1]);
            $this->flash('success', 'Statut utilisateur mis à jour.');
        }
        $this->redirect('/admin/users');
    }

    public function changeRole(): void {
        $this->requireRole('admin');
        $this->validateCsrf();
        $id   = (int)($_POST['id'] ?? 0);
        $role = in_array($_POST['role'] ?? '', ['admin','formateur','stagiaire']) ? $_POST['role'] : null;
        if ($id && $role) {
            $this->users->update($id, ['role' => $role]);
            $this->flash('success', 'Rôle mis à jour.');
        }
        $this->redirect('/admin/users');
    }

    public function deleteUser(): void {
        $this->requireRole('admin');
        $this->validateCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $u  = $this->users->find($id);
        if ($u && $u['role'] !== 'admin') {
            $this->users->delete($id);
            $this->flash('success', 'Utilisateur supprimé.');
        }
        $this->redirect('/admin/users');
    }

    public function courses(): void {
        $this->requireRole('admin');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $data = $this->courses->getForAdmin($page, 20);
        $this->view('admin/courses', [
            'user' => $this->currentUser(), 'courses' => $data['courses'],
            'total' => $data['total'], 'pages' => $data['pages'],
            'page' => $page, 'flash' => $this->getFlash(), 'csrf' => $this->generateCsrfToken(),
        ]);
    }

    public function toggleCourse(): void {
        $this->requireRole('admin');
        $this->validateCsrf();
        $id     = (int)($_POST['id'] ?? 0);
        $course = $this->courses->find($id);
        if ($course) {
            $newStatus = $course['status'] === 'archived' ? 'published' : 'archived';
            $this->courses->update($id, ['status' => $newStatus]);
            $this->flash('success', 'Statut de la formation mis à jour.');
        }
        $this->redirect('/admin/courses');
    }
}
