<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/CourseModel.php';
require_once __DIR__ . '/../models/ModuleModel.php';
require_once __DIR__ . '/../models/LessonModel.php';
require_once __DIR__ . '/../models/QuizModel.php';
require_once __DIR__ . '/../models/CertificateModel.php';

class StagiaireController extends Controller {
    private CourseModel $courses;
    private ModuleModel $modules;
    private LessonModel $lessons;
    private QuizModel $quizzes;
    private CertificateModel $certs;

    public function __construct() {
        $this->courses = new CourseModel();
        $this->modules = new ModuleModel();
        $this->lessons = new LessonModel();
        $this->quizzes = new QuizModel();
        $this->certs   = new CertificateModel();
    }

    public function dashboard(): void {
        $this->requireRole('stagiaire');
        $u = $this->currentUser();
        $enrolled = $this->courses->getEnrolledCourses($u['id']);
        $certs    = $this->certs->getByUser($u['id']);
        $inProgress = array_filter($enrolled, fn($c) => (int)$c['completed_lessons'] < (int)$c['total_lessons']);
        $completed  = array_filter($enrolled, fn($c) => (int)$c['total_lessons'] > 0 && (int)$c['completed_lessons'] >= (int)$c['total_lessons']);
        $this->view('stagiaire/dashboard', [
            'user' => $u, 'enrolled' => $enrolled,
            'inProgress' => array_values($inProgress), 'completed' => array_values($completed),
            'certs' => $certs, 'flash' => $this->getFlash(),
        ]);
    }

    public function catalog(): void {
        $this->requireRole('stagiaire');
        $u = $this->currentUser();
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 10;
        $data = $this->courses->getPublishedPaginated($page, $perPage);
        $courses = $data['courses'];
        $pages = $data['pages'];

        $enrolledIds = array_column(
            $this->courses->query("SELECT course_id FROM enrollments WHERE user_id = ?", [$u['id']]),
            'course_id'
        );
        foreach ($courses as &$c) $c['enrolled'] = in_array($c['id'], $enrolledIds);
        $this->view('stagiaire/catalog', [
            'user' => $u, 'courses' => $courses, 'flash' => $this->getFlash(),
            'page' => $page, 'pages' => $pages, 'total' => $data['total'],
            'csrf' => $this->generateCsrfToken(),
        ]);
    }

    public function courseDetail(string $courseId): void {
        $this->requireRole('stagiaire');
        $u = $this->currentUser();
        $course = $this->courses->getWithModules((int)$courseId);
        if (!$course || $course['status'] !== 'published') { $this->redirect('/stagiaire/courses'); }
        $enrolled = $this->courses->queryOne(
            "SELECT * FROM enrollments WHERE user_id=? AND course_id=?", [$u['id'], $courseId]
        );
        $progress = $enrolled ? $this->lessons->getCourseProgress($u['id'], (int)$courseId) : null;
        foreach ($course['modules'] as &$mod) {
            $mod['lessons'] = $this->lessons->getByModule($mod['id']);
            if ($enrolled) {
                foreach ($mod['lessons'] as &$l) {
                    $lp = $this->lessons->queryOne(
                        "SELECT * FROM lesson_progress WHERE user_id=? AND lesson_id=?", [$u['id'], $l['id']]
                    );
                    $l['completed'] = $lp ? (int)$lp['completed'] : 0;
                }
            }
            $mod['quiz'] = $this->quizzes->getByModule($mod['id']);
        }
        $this->view('stagiaire/course_detail', [
            'user' => $u, 'course' => $course, 'enrolled' => $enrolled,
            'progress' => $progress, 'flash' => $this->getFlash(), 'csrf' => $this->generateCsrfToken(),
        ]);
    }

    public function enroll(string $courseId): void {
        $this->requireRole('stagiaire');
        $this->validateCsrf();
        $u = $this->currentUser();
        $course = $this->courses->find((int)$courseId);
        if (!$course || $course['status'] !== 'published') {
            $this->redirect('/stagiaire/courses');
        }
        $existing = $this->courses->queryOne(
            "SELECT id FROM enrollments WHERE user_id=? AND course_id=?", [$u['id'], (int)$courseId]
        );
        if (!$existing) {
            $this->courses->execute(
                "INSERT INTO enrollments (user_id, course_id) VALUES (?,?)", [$u['id'], (int)$courseId]
            );
            $this->flash('success', 'Inscription réussie ! Bonne formation 🎓');
        }
        $this->redirect('/stagiaire/courses/' . (int)$courseId);
    }

    public function lesson(string $lessonId): void {
        $this->requireRole('stagiaire');
        $u      = $this->currentUser();
        $lesson = $this->lessons->getWithProgress((int)$lessonId, $u['id']);
        if (!$lesson) { $this->redirect('/stagiaire/dashboard'); }
        $module = $this->modules->find($lesson['module_id']);
        $course = $this->courses->find($module['course_id']);
        $enrolled = $this->courses->queryOne(
            "SELECT id FROM enrollments WHERE user_id=? AND course_id=?", [$u['id'], $course['id']]
        );
        if (!$enrolled && !$lesson['is_preview']) { $this->redirect("/stagiaire/courses/{$course['id']}"); }
        $allLessons = [];
        $allModules = $this->modules->getByCourse($course['id']);
        foreach ($allModules as $m) {
            $ls = $this->lessons->getByModule($m['id']);
            foreach ($ls as &$l) {
                $lp = $this->lessons->queryOne("SELECT completed FROM lesson_progress WHERE user_id=? AND lesson_id=?", [$u['id'], $l['id']]);
                $l['completed'] = $lp ? (int)$lp['completed'] : 0;
            }
            $m['lessons'] = $ls;
            $allLessons[] = $m;
        }
        $progress = $this->lessons->getCourseProgress($u['id'], $course['id']);
        $this->view('stagiaire/lesson', [
            'user' => $u, 'lesson' => $lesson, 'module' => $module,
            'course' => $course, 'allModules' => $allLessons, 'progress' => $progress,
            'flash' => $this->getFlash(), 'csrf' => $this->generateCsrfToken(),
        ]);
    }

    public function completeLesson(string $lessonId): void {
        $this->requireRole('stagiaire');
        $this->validateCsrf();
        $u      = $this->currentUser();
        $lesson = $this->lessons->find((int)$lessonId);
        $module = $this->modules->find($lesson['module_id']);
        $course = $this->courses->find($module['course_id']);
        $enrolled = $this->courses->queryOne(
            "SELECT id FROM enrollments WHERE user_id=? AND course_id=?", [$u['id'], $course['id']]
        );
        if (!$enrolled) { $this->json(['error' => 'Non inscrit à ce cours.'], 403); }
        $this->lessons->markComplete($u['id'], (int)$lessonId);
        $progress = $this->lessons->getCourseProgress($u['id'], $course['id']);
        if ($progress['percent'] >= 100) {
            $this->courses->execute(
                "UPDATE enrollments SET completed_at=NOW() WHERE user_id=? AND course_id=? AND completed_at IS NULL",
                [$u['id'], $course['id']]
            );
            $cert = $this->certs->issue($u['id'], $course['id']);
            // Génération PDF immédiate (pas de streaming, juste sauvegarde fichier)
            $certFull = $this->certs->findById((int)$cert['id']);
            if ($certFull) {
                $this->buildPdfFile($certFull);
            }
            $this->json(['success' => true, 'percent' => 100, 'redirect' => APP_URL . '/stagiaire/certificates']);
        } else {
            $this->json(['success' => true, 'percent' => $progress['percent']]);
        }
    }

    public function quiz(string $quizId): void {
        $this->requireRole('stagiaire');
        $u    = $this->currentUser();
        $quiz = $this->quizzes->getWithQuestions((int)$quizId);
        if (!$quiz) { $this->redirect('/stagiaire/dashboard'); }
        $enrolled = $this->quizzes->queryOne(
            "SELECT e.id FROM enrollments e
             JOIN modules m ON m.course_id = e.course_id
             JOIN quizzes q ON q.module_id = m.id
             WHERE q.id = ? AND e.user_id = ?",
            [(int)$quizId, $u['id']]
        );
        if (!$enrolled) { $this->redirect('/stagiaire/dashboard'); }
        $last = $this->quizzes->getLastAttempt($u['id'], (int)$quizId);
        $this->view('stagiaire/quiz', [
            'user' => $u, 'quiz' => $quiz, 'lastAttempt' => $last,
            'flash' => $this->getFlash(), 'csrf' => $this->generateCsrfToken(),
        ]);
    }

    public function submitQuiz(string $quizId): void {
        $this->requireRole('stagiaire');
        $this->validateCsrf();
        $u    = $this->currentUser();
        $enrolled = $this->quizzes->queryOne(
            "SELECT e.id FROM enrollments e
             JOIN modules m ON m.course_id = e.course_id
             JOIN quizzes q ON q.module_id = m.id
             WHERE q.id = ? AND e.user_id = ?",
            [(int)$quizId, $u['id']]
        );
        if (!$enrolled) { $this->redirect('/stagiaire/dashboard'); }
        $quiz = $this->quizzes->getWithQuestions((int)$quizId);
        $attemptId = $this->quizzes->startAttempt($u['id'], (int)$quizId);
        $answers   = $_POST['answers'] ?? [];
        $score     = $this->quizzes->submitAttempt($attemptId, $answers, $quiz['questions']);
        $passed    = $score >= $quiz['passing_score'];
        $this->flash($passed ? 'success' : 'error',
            $passed ? "Bravo ! Score : $score% - Quiz reussi !" : "Score : $score% - Essayez encore."
        );
        $this->redirect("/stagiaire/quizzes/$quizId");
    }

    public function certificates(): void {
        $this->requireRole('stagiaire');
        $u = $this->currentUser();
        $certs = $this->certs->getByUser($u['id']);
        $this->view('stagiaire/certificates', ['user' => $u, 'certs' => $certs, 'flash' => $this->getFlash()]);
    }

    public function downloadCertificate(string $id): void {
        $this->requireRole('stagiaire');
        $u    = $this->currentUser();
        $cert = $this->certs->find((int)$id);
        if (!$cert || (int)$cert['user_id'] !== (int)$u['id']) { $this->redirect('/stagiaire/certificates'); }
        $certData = $this->certs->queryOne(
            "SELECT cert.*, c.title AS course_title, u.name AS student_name, uf.name AS formateur_name
             FROM certificates cert JOIN courses c ON c.id=cert.course_id
             JOIN users u ON u.id=cert.user_id JOIN users uf ON uf.id=c.formateur_id
             WHERE cert.id=?", [(int)$id]
        );
        $this->streamPdf($certData);
    }

    // ── Génère le fichier PDF et le sauvegarde (sans streaming) ──
    private function buildPdfFile(array $cert): string {
        $certificateId = (int)($cert['id'] ?? 0);
        if ($certificateId <= 0) return '';

        $verifyUrl = APP_URL . '/verify/' . $cert['verify_code'];
        $date      = date('d/m/Y', strtotime((string)$cert['issued_at']));

        $pdfDir = STORAGE_PATH . 'certificates/';
        if (!is_dir($pdfDir)) mkdir($pdfDir, 0755, true);
        $pdfPath = $pdfDir . $cert['verify_code'] . '.pdf';

        // PDF déjà généré → retourne le chemin directement
        if (is_file($pdfPath) && filesize($pdfPath) > 0) return $pdfPath;

        require_once __DIR__ . '/../../vendor/vendor/setasign/fpdf/fpdf.php';

        // QR code
        $qrTmp = tempnam(sys_get_temp_dir(), 'qr_') . '.png';
        try {
            $qrCode = \Endroid\QrCode\QrCode::create($verifyUrl)->setSize(200)->setMargin(8);
            $result = (new \Endroid\QrCode\Writer\PngWriter())->write($qrCode);
            file_put_contents($qrTmp, $result->getString());
        } catch (\Throwable $e) {
            $qrTmp = null;
        }

        // Couleurs
        $navy   = [30,  58,  95];
        $yellow = [244, 180, 0];
        $ink    = [17,  24,  39];
        $muted  = [107, 114, 128];
        $white  = [255, 255, 255];

        $pdf = new \FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetAutoPageBreak(false);

        // Bandeau navy en haut
        $pdf->SetFillColor($navy[0], $navy[1], $navy[2]);
        $pdf->Rect(0, 0, 210, 42, 'F');

        // Logo Weiirdoo LMS
        $pdf->SetFont('Arial', 'B', 22);
        $pdf->SetTextColor($yellow[0], $yellow[1], $yellow[2]);
        $pdf->SetY(10);
        $pdf->Cell(0, 10, 'Weiirdoo LMS', 0, 1, 'C');

        $pdf->SetFont('Arial', '', 11);
        $pdf->SetTextColor($white[0], $white[1], $white[2]);
        $pdf->Cell(0, 8, 'Plateforme de formation en ligne', 0, 1, 'C');

        // Bordure décorative
        $pdf->SetDrawColor($yellow[0], $yellow[1], $yellow[2]);
        $pdf->SetLineWidth(1.2);
        $pdf->Rect(12, 48, 186, 234);

        // Titre certificat
        $pdf->SetFont('Arial', 'B', 28);
        $pdf->SetTextColor($ink[0], $ink[1], $ink[2]);
        $pdf->SetY(60);
        $pdf->Cell(0, 12, 'Certificat de Reussite', 0, 1, 'C');

        // Séparateur jaune
        $pdf->SetFillColor($yellow[0], $yellow[1], $yellow[2]);
        $pdf->Rect(75, 76, 60, 1.5, 'F');

        // Intro
        $pdf->SetFont('Arial', '', 12);
        $pdf->SetTextColor($muted[0], $muted[1], $muted[2]);
        $pdf->SetY(84);
        $pdf->Cell(0, 8, 'Ce certificat est delivre a', 0, 1, 'C');

        // Nom du stagiaire
        $pdf->SetFont('Arial', 'B', 24);
        $pdf->SetTextColor($navy[0], $navy[1], $navy[2]);
        $pdf->Ln(2);
        $pdf->Cell(0, 12, iconv('UTF-8', 'windows-1252//TRANSLIT', (string)$cert['student_name']), 0, 1, 'C');

        // Séparateur
        $pdf->SetFillColor($navy[0], $navy[1], $navy[2]);
        $pdf->Rect(75, 110, 60, 0.8, 'F');

        // Formation
        $pdf->SetFont('Arial', '', 12);
        $pdf->SetTextColor($muted[0], $muted[1], $muted[2]);
        $pdf->SetY(116);
        $pdf->Cell(0, 7, 'pour avoir complete avec succes la formation', 0, 1, 'C');

        $pdf->SetFont('Arial', 'B', 16);
        $pdf->SetTextColor($ink[0], $ink[1], $ink[2]);
        $pdf->Ln(2);
        $pdf->MultiCell(0, 9, iconv('UTF-8', 'windows-1252//TRANSLIT', (string)$cert['course_title']), 0, 'C');

        // Meta : date + formateur
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetTextColor($muted[0], $muted[1], $muted[2]);
        $pdf->Ln(6);
        $metaLine = 'Delivre le ' . $date . '   |   Formateur : ' . iconv('UTF-8', 'windows-1252//TRANSLIT', (string)($cert['formateur_name'] ?? ''));
        $pdf->Cell(0, 7, $metaLine, 0, 1, 'C');

        // QR code centré
        $pdf->Ln(8);
        $qrSize = 38;
        if ($qrTmp && is_file($qrTmp)) {
            $pdf->Image($qrTmp, ($pdf->GetPageWidth() - $qrSize) / 2, $pdf->GetY(), $qrSize, $qrSize);
            $pdf->Ln($qrSize + 4);
        }

        // URL de vérification
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetTextColor($muted[0], $muted[1], $muted[2]);
        $pdf->Cell(0, 5, 'Verifiez ce certificat sur :', 0, 1, 'C');
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetTextColor($navy[0], $navy[1], $navy[2]);
        $pdf->MultiCell(0, 5, (string)$verifyUrl, 0, 'C');

        $pdf->SetFont('Arial', '', 9);
        $pdf->SetTextColor($muted[0], $muted[1], $muted[2]);
        $pdf->Ln(1);
        $pdf->Cell(0, 5, 'Code : ' . (string)$cert['verify_code'], 0, 1, 'C');

        // Pied de page navy
        $pdf->SetFillColor($navy[0], $navy[1], $navy[2]);
        $pdf->Rect(0, 285, 210, 12, 'F');
        $pdf->SetFont('Arial', '', 8);
        $pdf->SetTextColor($white[0], $white[1], $white[2]);
        $pdf->SetY(288);
        $pdf->Cell(0, 5, 'Weiirdoo LMS  –  Ce certificat a ete genere automatiquement et est verifiable en ligne.', 0, 0, 'C');

        // Sauvegarde
        $pdf->Output('F', $pdfPath);
        $this->certs->setPdfPath($certificateId, 'storage/certificates/' . $cert['verify_code'] . '.pdf');

        if ($qrTmp && is_file($qrTmp)) @unlink($qrTmp);

        return $pdfPath;
    }

    // ── Build + stream vers le navigateur ────────────────────────
    private function streamPdf(array $cert): void {
        if (empty($cert['id'])) {
            header('Content-Type: text/plain; charset=utf-8');
            echo 'Certificat introuvable.';
            exit;
        }
        $pdfPath = $this->buildPdfFile($cert);
        $this->downloadPdf($pdfPath);
    }

    private function downloadPdf(string $pdfPath): void {
        if (!is_file($pdfPath)) {
            header('Content-Type: text/plain; charset=utf-8');
            echo 'PDF introuvable.';
            exit;
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="certificat-weiirdoo.pdf"');
        header('Content-Length: ' . filesize($pdfPath));
        readfile($pdfPath);
        exit;
    }

}
