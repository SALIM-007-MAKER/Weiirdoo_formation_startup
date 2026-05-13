<?php
require_once __DIR__ . '/../../core/Model.php';

class CourseModel extends Model {
    protected string $table = 'courses';

    public function getPublished(int $limit = 50, int $offset = 0): array {
        $limit  = max(1, $limit);
        $offset = max(0, $offset);
        return $this->query(
            "SELECT c.*, u.name AS formateur_name,
                    (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id) AS student_count,
                    (SELECT COUNT(*) FROM modules m WHERE m.course_id = c.id) AS module_count
             FROM courses c
             JOIN users u ON u.id = c.formateur_id
             WHERE c.status = 'published'
             ORDER BY c.created_at DESC
             LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    public function getPublishedPaginated(int $page = 1, int $perPage = 10): array {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;
        $courses = $this->getPublished($perPage, $offset);
        $total = (int)$this->count("status = 'published'");
        $pages = (int)ceil($total / $perPage);
        return ['courses' => $courses, 'total' => $total, 'pages' => $pages];
    }


    public function getByFormateur(int $formateurId): array {
        return $this->query(
            "SELECT c.*,
                    (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id) AS student_count,
                    (SELECT COUNT(*) FROM modules m WHERE m.course_id = c.id) AS module_count
             FROM courses c
             WHERE c.formateur_id = ?
             ORDER BY c.created_at DESC",
            [$formateurId]
        );
    }

    public function getWithModules(int $courseId): array|false {
        $course = $this->queryOne(
            "SELECT c.*, u.name AS formateur_name FROM courses c JOIN users u ON u.id = c.formateur_id WHERE c.id = ?",
            [$courseId]
        );
        if (!$course) return false;

        $modules = $this->query(
            "SELECT m.*, (SELECT COUNT(*) FROM lessons l WHERE l.module_id = m.id) AS lesson_count
             FROM modules m WHERE m.course_id = ? ORDER BY m.position",
            [$courseId]
        );
        $course['modules'] = $modules;
        return $course;
    }

    public function getForAdmin(int $page = 1, int $perPage = 20): array {
        $page    = max(1, $page);
        $perPage = max(1, $perPage);
        $offset  = ($page - 1) * $perPage;
        $courses = $this->query(
            "SELECT c.*, u.name AS formateur_name,
                    (SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id) AS student_count
             FROM courses c
             JOIN users u ON u.id = c.formateur_id
             ORDER BY c.created_at DESC
             LIMIT ? OFFSET ?",
            [$perPage, $offset]
        );
        $total = $this->count();
        return ['courses' => $courses, 'total' => $total, 'pages' => ceil($total / $perPage)];
    }

    public function slugify(string $title): string {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        $existing = $this->findOneWhere('slug', $slug);
        return $existing ? $slug . '-' . time() : $slug;
    }

    public function getStats(): array {
        $total     = $this->count();
        $published = $this->count("status = 'published'");
        $draft     = $this->count("status = 'draft'");
        $archived  = $this->count("status = 'archived'");
        return compact('total','published','draft','archived');
    }

    public function getEnrolledCourses(int $userId): array {
        return $this->query(
            "SELECT c.*, e.enrolled_at, e.completed_at, u.name AS formateur_name,
                    (SELECT COUNT(*) FROM lessons l JOIN modules m ON l.module_id = m.id WHERE m.course_id = c.id) AS total_lessons,
                    (SELECT COUNT(*) FROM lesson_progress lp
                     JOIN lessons l ON l.id = lp.lesson_id
                     JOIN modules m ON l.module_id = m.id
                     WHERE m.course_id = c.id AND lp.user_id = ? AND lp.completed = 1) AS completed_lessons
             FROM enrollments e
             JOIN courses c ON c.id = e.course_id
             JOIN users u ON u.id = c.formateur_id
             WHERE e.user_id = ?
             ORDER BY e.enrolled_at DESC",
            [$userId, $userId]
        );
    }
}
