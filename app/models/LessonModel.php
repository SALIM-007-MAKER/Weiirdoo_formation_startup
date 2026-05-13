<?php
require_once __DIR__ . '/../../core/Model.php';

class LessonModel extends Model {
    protected string $table = 'lessons';

    public function getByModule(int $moduleId): array {
        return $this->query(
            "SELECT * FROM lessons WHERE module_id = ? ORDER BY position",
            [$moduleId]
        );
    }

    public function getNextPosition(int $moduleId): int {
        $result = $this->queryOne(
            "SELECT COALESCE(MAX(position), -1) + 1 AS next_pos FROM lessons WHERE module_id = ?",
            [$moduleId]
        );
        return (int)($result['next_pos'] ?? 0);
    }

    public function getWithProgress(int $lessonId, int $userId): array|false {
        return $this->queryOne(
            "SELECT l.*, lp.completed, lp.watched_sec
             FROM lessons l
             LEFT JOIN lesson_progress lp ON lp.lesson_id = l.id AND lp.user_id = ?
             WHERE l.id = ?",
            [$userId, $lessonId]
        );
    }

    public function markComplete(int $userId, int $lessonId): void {
        $this->execute(
            "INSERT INTO lesson_progress (user_id, lesson_id, completed, completed_at)
             VALUES (?, ?, 1, NOW())
             ON DUPLICATE KEY UPDATE completed = 1, completed_at = NOW()",
            [$userId, $lessonId]
        );
    }

    public function updateWatchTime(int $userId, int $lessonId, int $seconds): void {
        $this->execute(
            "INSERT INTO lesson_progress (user_id, lesson_id, watched_sec)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE watched_sec = GREATEST(watched_sec, ?)",
            [$userId, $lessonId, $seconds, $seconds]
        );
    }

    public function getCourseProgress(int $userId, int $courseId): array {
        $total = (int)$this->queryOne(
            "SELECT COUNT(*) AS cnt FROM lessons l JOIN modules m ON l.module_id = m.id WHERE m.course_id = ?",
            [$courseId]
        )['cnt'];

        $completed = (int)$this->queryOne(
            "SELECT COUNT(*) AS cnt FROM lesson_progress lp
             JOIN lessons l ON l.id = lp.lesson_id
             JOIN modules m ON l.module_id = m.id
             WHERE m.course_id = ? AND lp.user_id = ? AND lp.completed = 1",
            [$courseId, $userId]
        )['cnt'];

        $percent = $total > 0 ? round(($completed / $total) * 100) : 0;
        return ['total' => $total, 'completed' => $completed, 'percent' => $percent];
    }
}
