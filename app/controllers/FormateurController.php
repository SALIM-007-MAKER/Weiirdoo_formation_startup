<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/CourseModel.php';
require_once __DIR__ . '/../models/ModuleModel.php';
require_once __DIR__ . '/../models/LessonModel.php';
require_once __DIR__ . '/../models/QuizModel.php';
require_once __DIR__ . '/../models/UserModel.php';

class FormateurController extends Controller {
    private CourseModel $courses;
    private ModuleModel $modules;
    private LessonModel $lessons;
    private QuizModel $quizzes;
    private UserModel $users;

    public function __construct() {
        $this->courses = new CourseModel();
        $this->modules = new ModuleModel();
        $this->lessons = new LessonModel();
        $this->quizzes = new QuizModel();
        $this->users   = new UserModel();
    }

    public function dashboard(): void {
        $this->requireRole('formateur');
        $u = $this->currentUser();
        $myCourses = $this->courses->getByFormateur($u['id']);
        $totalStudents = array_sum(array_column($myCourses, 'student_count'));
        $this->view('formateur/dashboard', [
            'user' => $u, 'courses' => $myCourses,
            'totalStudents' => $totalStudents, 'flash' => $this->getFlash(),
        ]);
    }

    public function courses(): void {
        $this->requireRole('formateur');
        $u = $this->currentUser();
        $this->view('formateur/courses', [
            'user' => $u, 'courses' => $this->courses->getByFormateur($u['id']),
            'flash' => $this->getFlash(), 'csrf' => $this->generateCsrfToken(),
        ]);
    }

    public function createCourse(): void {
        $this->requireRole('formateur');
        $this->view('formateur/course_form', [
            'user' => $this->currentUser(), 'course' => null,
            'flash' => $this->getFlash(), 'csrf' => $this->generateCsrfToken(),
        ]);
    }

    public function storeCourse(): void {
        $this->requireRole('formateur');
        $this->validateCsrf();
        $u = $this->currentUser();
        $title = $this->input('title');
        if (!$title) { $this->flash('error','Titre requis.'); $this->redirect('/formateur/courses/create'); }
        $thumbnail = '';
        if (!empty($_FILES['thumbnail']['name'])) $thumbnail = $this->uploadImage($_FILES['thumbnail']);
        $allowedLevels  = ['debutant', 'intermediaire', 'avance'];
        $allowedStatuses = ['draft', 'published', 'archived'];
        $level  = in_array($_POST['level']  ?? '', $allowedLevels,  true) ? $_POST['level']  : 'debutant';
        $status = in_array($_POST['status'] ?? '', $allowedStatuses, true) ? $_POST['status'] : 'draft';
        $id = $this->courses->insert([
            'formateur_id' => $u['id'], 'title' => $title,
            'slug' => $this->courses->slugify($title),
            'description' => $this->input('description'),
            'level' => $level, 'thumbnail' => $thumbnail,
            'duration_hours' => max(0, (float)($_POST['duration_hours'] ?? 0)),
            'status' => $status,
        ]);
        $this->flash('success', 'Formation créée ! Ajoutez maintenant vos modules.');
        $this->redirect("/formateur/courses/$id/modules");
    }

    public function editCourse(string $id): void {
        $this->requireRole('formateur');
        $course = $this->courses->find((int)$id);
        $this->checkOwnership($course);
        $this->view('formateur/course_form', [
            'user' => $this->currentUser(), 'course' => $course,
            'flash' => $this->getFlash(), 'csrf' => $this->generateCsrfToken(),
        ]);
    }

    public function updateCourse(string $id): void {
        $this->requireRole('formateur');
        $this->validateCsrf();
        $course = $this->courses->find((int)$id);
        $this->checkOwnership($course);
        $allowedLevels  = ['debutant', 'intermediaire', 'avance'];
        $allowedStatuses = ['draft', 'published', 'archived'];
        $data = [
            'title' => $this->input('title'), 'description' => $this->input('description'),
            'level'  => in_array($_POST['level']  ?? '', $allowedLevels,  true) ? $_POST['level']  : 'debutant',
            'duration_hours' => max(0, (float)($_POST['duration_hours'] ?? 0)),
            'status' => in_array($_POST['status'] ?? '', $allowedStatuses, true) ? $_POST['status'] : 'draft',
        ];
        if (!empty($_FILES['thumbnail']['name'])) $data['thumbnail'] = $this->uploadImage($_FILES['thumbnail']);
        $this->courses->update((int)$id, $data);
        $this->flash('success', 'Formation mise à jour.');
        $this->redirect("/formateur/courses/$id/modules");
    }

    public function deleteCourse(string $id): void {
        $this->requireRole('formateur');
        $this->validateCsrf();
        $course = $this->courses->find((int)$id);
        $this->checkOwnership($course);
        $this->courses->delete((int)$id);
        $this->flash('success', 'Formation supprimée.');
        $this->redirect('/formateur/courses');
    }

    public function modules(string $courseId): void {
        $this->requireRole('formateur');
        $course = $this->courses->getWithModules((int)$courseId);
        $this->checkOwnership($course);
        $this->view('formateur/modules', [
            'user' => $this->currentUser(), 'course' => $course,
            'modules' => $course['modules'], 'flash' => $this->getFlash(),
            'csrf' => $this->generateCsrfToken(),
        ]);
    }

    public function storeModule(string $courseId): void {
        $this->requireRole('formateur');
        $this->validateCsrf();
        $course = $this->courses->find((int)$courseId);
        $this->checkOwnership($course);
        $pos = $this->modules->getNextPosition((int)$courseId);
        $this->modules->insert([
            'course_id' => (int)$courseId, 'title' => $this->input('title'),
            'description' => $this->input('description'), 'position' => $pos,
        ]);
        $this->flash('success', 'Module ajouté.');
        $this->redirect("/formateur/courses/$courseId/modules");
    }

    public function editModule(string $id): void {
        $this->requireRole('formateur');
        $module = $this->modules->find((int)$id);
        $course = $this->courses->find($module['course_id']);
        $this->checkOwnership($course);
        $this->view('formateur/module_form', [
            'user' => $this->currentUser(), 'module' => $module, 'course' => $course,
            'flash' => $this->getFlash(), 'csrf' => $this->generateCsrfToken(),
        ]);
    }

    public function updateModule(string $id): void {
        $this->requireRole('formateur');
        $this->validateCsrf();
        $module = $this->modules->find((int)$id);
        $course = $this->courses->find($module['course_id']);
        $this->checkOwnership($course);
        $this->modules->update((int)$id, ['title' => $this->input('title'), 'description' => $this->input('description')]);
        $this->flash('success', 'Module mis à jour.');
        $this->redirect("/formateur/courses/{$module['course_id']}/modules");
    }

    public function deleteModule(string $id): void {
        $this->requireRole('formateur');
        $this->validateCsrf();
        $module = $this->modules->find((int)$id);
        $course = $this->courses->find($module['course_id']);
        $this->checkOwnership($course);
        $cid = $module['course_id'];
        $this->modules->delete((int)$id);
        $this->flash('success', 'Module supprimé.');
        $this->redirect("/formateur/courses/$cid/modules");
    }

    public function lessons(string $moduleId): void {
        $this->requireRole('formateur');
        $module = $this->modules->getWithLessons((int)$moduleId);
        $course = $this->courses->find($module['course_id']);
        $this->checkOwnership($course);
        $this->view('formateur/lessons', [
            'user' => $this->currentUser(), 'module' => $module, 'course' => $course,
            'lessons' => $module['lessons'], 'flash' => $this->getFlash(),
            'csrf' => $this->generateCsrfToken(),
        ]);
    }

    public function storeLesson(string $moduleId): void {
        $this->requireRole('formateur');
        $this->validateCsrf();
        $module = $this->modules->find((int)$moduleId);
        $course = $this->courses->find($module['course_id']);
        $this->checkOwnership($course);
        $pos = $this->lessons->getNextPosition((int)$moduleId);
        $this->lessons->insert([
            'module_id'      => (int)$moduleId,
            'title'          => $this->input('title'),
            'content'        => $this->safeHtml($_POST['content'] ?? ''),
            'video_url'      => $this->input('video_url'),
            'video_platform' => in_array($_POST['video_platform'] ?? '', ['youtube','vimeo','cloudinary','other'], true)
                                    ? $_POST['video_platform'] : 'youtube',
            'duration_min'   => (int)($_POST['duration_min'] ?? 0),
            'is_preview'     => isset($_POST['is_preview']) ? 1 : 0,
            'resources'      => $this->parseResources(),
            'position'       => $pos,
        ]);
        $this->flash('success', 'Leçon ajoutée.');
        $this->redirect("/formateur/modules/$moduleId/lessons");
    }

    public function editLesson(string $id): void {
        $this->requireRole('formateur');
        $lesson = $this->lessons->find((int)$id);
        $module = $this->modules->find($lesson['module_id']);
        $course = $this->courses->find($module['course_id']);
        $this->checkOwnership($course);
        $this->view('formateur/lesson_form', [
            'user' => $this->currentUser(), 'lesson' => $lesson,
            'module' => $module, 'course' => $course,
            'flash' => $this->getFlash(), 'csrf' => $this->generateCsrfToken(),
        ]);
    }

    public function updateLesson(string $id): void {
        $this->requireRole('formateur');
        $this->validateCsrf();
        $lesson = $this->lessons->find((int)$id);
        $module = $this->modules->find($lesson['module_id']);
        $course = $this->courses->find($module['course_id']);
        $this->checkOwnership($course);
        $this->lessons->update((int)$id, [
            'title'          => $this->input('title'),
            'content'        => $this->safeHtml($_POST['content'] ?? ''),
            'video_url'      => $this->input('video_url'),
            'video_platform' => in_array($_POST['video_platform'] ?? '', ['youtube','vimeo','cloudinary','other'], true)
                                    ? $_POST['video_platform'] : 'youtube',
            'duration_min'   => (int)($_POST['duration_min'] ?? 0),
            'is_preview'     => isset($_POST['is_preview']) ? 1 : 0,
            'resources'      => $this->parseResources(),
        ]);
        $this->flash('success', 'Leçon mise à jour.');
        $this->redirect("/formateur/modules/{$lesson['module_id']}/lessons");
    }

    public function deleteLesson(string $id): void {
        $this->requireRole('formateur');
        $this->validateCsrf();
        $lesson = $this->lessons->find((int)$id);
        $mid = $lesson['module_id'];
        $module = $this->modules->find($mid);
        $course = $this->courses->find($module['course_id']);
        $this->checkOwnership($course);
        $this->lessons->delete((int)$id);
        $this->flash('success', 'Leçon supprimée.');
        $this->redirect("/formateur/modules/$mid/lessons");
    }

    public function quiz(string $moduleId): void {
        $this->requireRole('formateur');
        $module = $this->modules->find((int)$moduleId);
        $course = $this->courses->find($module['course_id']);
        $this->checkOwnership($course);
        $quiz = $this->quizzes->getByModule((int)$moduleId);
        $quizWithQ = $quiz ? $this->quizzes->getWithQuestions($quiz['id']) : null;
        $this->view('formateur/quiz', [
            'user' => $this->currentUser(), 'module' => $module, 'course' => $course,
            'quiz' => $quizWithQ, 'flash' => $this->getFlash(), 'csrf' => $this->generateCsrfToken(),
        ]);
    }

    public function storeQuiz(string $moduleId): void {
        $this->requireRole('formateur');
        $this->validateCsrf();
        $module = $this->modules->find((int)$moduleId);
        $course = $this->courses->find($module['course_id']);
        $this->checkOwnership($course);
        $existing = $this->quizzes->getByModule((int)$moduleId);
        if ($existing) {
            $quizId = $existing['id'];
            $this->quizzes->update($quizId, ['title' => $this->input('title'), 'passing_score' => (int)($_POST['passing_score'] ?? 70)]);
            $this->quizzes->execute("DELETE FROM quiz_questions WHERE quiz_id = ?", [$quizId]);
        } else {
            $quizId = $this->quizzes->insert(['module_id' => (int)$moduleId, 'title' => $this->input('title'), 'passing_score' => (int)($_POST['passing_score'] ?? 70)]);
        }
        $allowedTypes = ['qcm', 'true_false', 'open'];
        foreach (($_POST['questions'] ?? []) as $pos => $q) {
            if (empty(trim($q['question'] ?? ''))) continue;
            $qType  = in_array($q['type'] ?? '', $allowedTypes, true) ? $q['type'] : 'qcm';
            $qPts   = max(1, (int)($q['points'] ?? 1));
            $this->quizzes->execute(
                "INSERT INTO quiz_questions (quiz_id,question,type,points,position) VALUES (?,?,?,?,?)",
                [$quizId, trim($q['question']), $qType, $qPts, (int)$pos]
            );
            $qId = (int)$this->quizzes->queryOne("SELECT LAST_INSERT_ID() AS id")['id'];
            if (in_array($qType, ['qcm', 'true_false'])) {
                $correct = (int)($q['correct'] ?? 0);
                foreach (($q['options'] ?? []) as $i => $opt) {
                    if (empty(trim($opt))) continue;
                    $this->quizzes->execute(
                        "INSERT INTO quiz_options (question_id,option_text,is_correct) VALUES (?,?,?)",
                        [$qId, trim($opt), $i == $correct ? 1 : 0]
                    );
                }
            }
        }
        $this->flash('success', 'Quiz sauvegardé.');
        $this->redirect("/formateur/modules/$moduleId/quiz");
    }

    public function students(): void {
        $this->requireRole('formateur');
        $u = $this->currentUser();
        $students = $this->users->query(
            "SELECT DISTINCT u.*, e.enrolled_at, c.title AS course_title FROM enrollments e JOIN users u ON u.id=e.user_id JOIN courses c ON c.id=e.course_id WHERE c.formateur_id=? ORDER BY e.enrolled_at DESC",
            [$u['id']]
        );
        $this->view('formateur/students', ['user' => $u, 'students' => $students, 'flash' => $this->getFlash()]);
    }

    public function studentDetail(string $studentId): void {
        $this->requireRole('formateur');
        $u = $this->currentUser();
        $student = $this->users->find((int)$studentId);
        $courses = $this->courses->query(
            "SELECT c.*, e.enrolled_at,
             (SELECT COUNT(*) FROM lessons l JOIN modules m ON l.module_id=m.id WHERE m.course_id=c.id) AS total_lessons,
             (SELECT COUNT(*) FROM lesson_progress lp JOIN lessons l ON l.id=lp.lesson_id JOIN modules m ON l.module_id=m.id WHERE m.course_id=c.id AND lp.user_id=? AND lp.completed=1) AS done_lessons
             FROM enrollments e JOIN courses c ON c.id=e.course_id WHERE e.user_id=? AND c.formateur_id=?",
            [(int)$studentId, (int)$studentId, $u['id']]
        );
        $this->view('formateur/student_detail', ['user' => $u, 'student' => $student, 'courses' => $courses, 'flash' => $this->getFlash()]);
    }

    private function parseResources(): string|null {
        $names = $_POST['resource_name'] ?? [];
        $urls  = $_POST['resource_url']  ?? [];
        $resources = [];
        foreach ($names as $i => $name) {
            $name = trim((string)$name);
            $url  = trim((string)($urls[$i] ?? ''));
            if ($name !== '' && $url !== '') {
                $resources[] = ['name' => $name, 'url' => $url];
            }
        }
        return !empty($resources) ? json_encode($resources, JSON_UNESCAPED_UNICODE) : null;
    }

    private function checkOwnership(?array $course): void {
        if (!$course || (int)$course['formateur_id'] !== (int)$this->currentUser()['id']) {
            $this->flash('error','Acces refuse.'); $this->redirect('/formateur/courses');
        }
    }

    private function uploadImage(array $file): string {
        if ($file['error'] !== UPLOAD_ERR_OK) return '';
        if ($file['size'] > 5 * 1024 * 1024) return ''; // 5 MB max
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg','jpeg','png','webp'])) return '';
        $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
        $mime = mime_content_type($file['tmp_name']);
        if (!in_array($mime, $allowedMime)) return '';
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        $dir  = UPLOAD_PATH . 'thumbnails/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        move_uploaded_file($file['tmp_name'], $dir . $name);
        return 'thumbnails/' . $name;
    }
}
