<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';
class ProfileController extends Controller {
    private UserModel $users;
    public function __construct() { $this->users = new UserModel(); }
    public function index(): void {
        $this->requireAuth();
        $u = $this->users->find($_SESSION['user_id']);
        $this->view('profile/index', ['user' => $u, 'flash' => $this->getFlash(), 'csrf' => $this->generateCsrfToken()]);
    }
    public function update(): void {
        $this->requireAuth();
        $this->validateCsrf();
        $id = $_SESSION['user_id'];
        $data = ['name' => $this->input('name'), 'bio' => $this->input('bio')];
        if (!empty($_POST['password']) && strlen($_POST['password']) >= 8) {
            $data['password'] = password_hash($_POST['password'], PASSWORD_BCRYPT);
        }
        $this->users->update($id, $data);
        $_SESSION['user_name'] = $data['name'];
        $this->flash('success', 'Profil mis à jour.');
        $this->redirect('/profile');
    }
}
