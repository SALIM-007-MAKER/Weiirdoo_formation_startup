<?php
require_once __DIR__ . '/../../core/Controller.php';
class ErrorController extends Controller {
    public function forbidden(): void {
        http_response_code(403);
        $this->view('errors/403', ['user' => $this->currentUser()], 'minimal');
    }
}
