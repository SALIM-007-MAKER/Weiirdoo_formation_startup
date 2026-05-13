<?php
// ─── Bootstrap ───────────────────────────────────────────────
require_once __DIR__ . '/config/app.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start(SESSION_OPTIONS);
}
require_once __DIR__ . '/vendor/vendor/autoload.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/core/Controller.php';
require_once __DIR__ . '/core/Router.php';

// ─── Routes ──────────────────────────────────────────────────
$router = new Router();

// Auth
$router->get('/',                    'AuthController',        'login');
$router->get('/auth/login',          'AuthController',        'login');
$router->post('/auth/login',         'AuthController',        'loginPost');
$router->get('/auth/register',       'AuthController',        'register');
$router->post('/auth/register',      'AuthController',        'registerPost');
$router->get('/auth/logout',         'AuthController',        'logout');
$router->get('/auth/forgot',              'AuthController', 'forgot');
$router->post('/auth/forgot',             'AuthController', 'forgotPost');
$router->get('/auth/reset/{token}',       'AuthController', 'resetPassword');
$router->post('/auth/reset/{token}',      'AuthController', 'resetPasswordPost');

// Admin
$router->get('/admin/dashboard',     'AdminController',       'dashboard');
$router->get('/admin/users',         'AdminController',       'users');
$router->post('/admin/users/toggle', 'AdminController',       'toggleUser');
$router->post('/admin/users/role',   'AdminController',       'changeRole');
$router->post('/admin/users/delete',     'AdminController',  'deleteUser');
$router->get('/admin/courses',       'AdminController',       'courses');
$router->post('/admin/courses/toggle','AdminController',      'toggleCourse');

// Formateur
$router->get('/formateur/dashboard', 'FormateurController',   'dashboard');
$router->get('/formateur/courses',   'FormateurController',   'courses');
$router->get('/formateur/courses/create', 'FormateurController', 'createCourse');
$router->post('/formateur/courses/create','FormateurController', 'storeCourse');
$router->get('/formateur/courses/{id}/edit','FormateurController','editCourse');
$router->post('/formateur/courses/{id}/edit','FormateurController','updateCourse');
$router->post('/formateur/courses/{id}/delete','FormateurController','deleteCourse');
$router->get('/formateur/courses/{id}/modules','FormateurController','modules');
$router->post('/formateur/courses/{id}/modules','FormateurController','storeModule');
$router->get('/formateur/modules/{id}/edit','FormateurController','editModule');
$router->post('/formateur/modules/{id}/edit','FormateurController','updateModule');
$router->post('/formateur/modules/{id}/delete','FormateurController','deleteModule');
$router->get('/formateur/modules/{id}/lessons','FormateurController','lessons');
$router->post('/formateur/modules/{id}/lessons','FormateurController','storeLesson');
$router->get('/formateur/lessons/{id}/edit','FormateurController','editLesson');
$router->post('/formateur/lessons/{id}/edit','FormateurController','updateLesson');
$router->post('/formateur/lessons/{id}/delete','FormateurController','deleteLesson');
$router->get('/formateur/modules/{id}/quiz','FormateurController','quiz');
$router->post('/formateur/modules/{id}/quiz','FormateurController','storeQuiz');
$router->get('/formateur/students',  'FormateurController',   'students');
$router->get('/formateur/students/{id}','FormateurController','studentDetail');

// Stagiaire
$router->get('/stagiaire/dashboard', 'StagiaireController',  'dashboard');
$router->get('/stagiaire/courses',   'StagiaireController',  'catalog');
$router->get('/stagiaire/courses/{id}','StagiaireController','courseDetail');
$router->post('/stagiaire/courses/{id}/enroll','StagiaireController','enroll');
$router->get('/stagiaire/lessons/{id}','StagiaireController','lesson');
$router->post('/stagiaire/lessons/{id}/complete','StagiaireController','completeLesson');
$router->get('/stagiaire/quizzes/{id}','StagiaireController','quiz');
$router->post('/stagiaire/quizzes/{id}/submit','StagiaireController','submitQuiz');
$router->get('/stagiaire/certificates','StagiaireController','certificates');
$router->get('/stagiaire/certificates/{id}/download','StagiaireController','downloadCertificate');

// Public certificate verification
$router->get('/verify/{code}',       'CertificateController', 'verify');

// Profile
$router->get('/profile',             'ProfileController',     'index');
$router->post('/profile',            'ProfileController',     'update');

// Errors
$router->get('/errors/403',          'ErrorController',       'forbidden');

// ─── Dispatch ────────────────────────────────────────────────
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
