<?php
require_once __DIR__ . '/../../core/Model.php';

class ModuleModel extends Model {
    protected string $table = 'modules';

    public function getByCourse(int $courseId): array {
        return $this->query(
            "SELECT m.*, 
                    (SELECT COUNT(*) FROM lessons l WHERE l.module_id = m.id) AS lesson_count,
                    (SELECT COUNT(*) FROM quizzes q WHERE q.module_id = m.id) AS quiz_count
             FROM modules m
             WHERE m.course_id = ?
             ORDER BY m.position",
            [$courseId]
        );
    }

    public function getNextPosition(int $courseId): int {
        $result = $this->queryOne(
            "SELECT COALESCE(MAX(position), -1) + 1 AS next_pos FROM modules WHERE course_id = ?",
            [$courseId]
        );
        return (int)($result['next_pos'] ?? 0);
    }

    public function getWithLessons(int $moduleId): array|false {
        $module = $this->find($moduleId);
        if (!$module) return false;
        $module['lessons'] = $this->query(
            "SELECT * FROM lessons WHERE module_id = ? ORDER BY position",
            [$moduleId]
        );
        return $module;
    }

    public function reorder(int $moduleId, int $newPosition): void {
        $module = $this->find($moduleId);
        if (!$module) return;
        $this->execute(
            "UPDATE modules SET position = position + 1 WHERE course_id = ? AND position >= ?",
            [$module['course_id'], $newPosition]
        );
        $this->update($moduleId, ['position' => $newPosition]);
    }
}
