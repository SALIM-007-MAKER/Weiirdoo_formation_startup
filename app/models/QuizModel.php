<?php
require_once __DIR__ . '/../../core/Model.php';

class QuizModel extends Model {
    protected string $table = 'quizzes';

    public function getByModule(int $moduleId): array|false {
        return $this->queryOne("SELECT * FROM quizzes WHERE module_id = ?", [$moduleId]);
    }

    public function getWithQuestions(int $quizId): array|false {
        $quiz = $this->find($quizId);
        if (!$quiz) return false;

        $questions = $this->query(
            "SELECT * FROM quiz_questions WHERE quiz_id = ? ORDER BY position",
            [$quizId]
        );

        foreach ($questions as &$q) {
            $q['options'] = $this->query(
                "SELECT * FROM quiz_options WHERE question_id = ?",
                [$q['id']]
            );
        }
        $quiz['questions'] = $questions;
        return $quiz;
    }

    public function getLastAttempt(int $userId, int $quizId): array|false {
        return $this->queryOne(
            "SELECT * FROM quiz_attempts WHERE user_id = ? AND quiz_id = ? ORDER BY started_at DESC LIMIT 1",
            [$userId, $quizId]
        );
    }

    public function startAttempt(int $userId, int $quizId): int {
        return $this->insert([
            'user_id'    => $userId,
            'quiz_id'    => $quizId,
            'started_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function submitAttempt(int $attemptId, array $answers, array $questions): float {
        $totalPoints = 0;
        $earnedPoints = 0;

        foreach ($questions as $q) {
            $totalPoints += $q['points'];
            $selected = $answers[$q['id']] ?? null;

            if ($q['type'] === 'qcm' || $q['type'] === 'true_false') {
                $correct = $this->queryOne(
                    "SELECT id FROM quiz_options WHERE question_id = ? AND is_correct = 1 LIMIT 1",
                    [$q['id']]
                );
                $isCorrect = $correct && $selected == $correct['id'] ? 1 : 0;
                if ($isCorrect) $earnedPoints += $q['points'];

                $this->execute(
                    "INSERT INTO quiz_answers (attempt_id, question_id, selected_option_id, is_correct)
                     VALUES (?, ?, ?, ?)",
                    [$attemptId, $q['id'], $selected, $isCorrect]
                );
            } else {
                $this->execute(
                    "INSERT INTO quiz_answers (attempt_id, question_id, open_answer)
                     VALUES (?, ?, ?)",
                    [$attemptId, $q['id'], $selected]
                );
            }
        }

        $score = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100, 2) : 0;

        $quiz = $this->find($this->queryOne(
            "SELECT quiz_id FROM quiz_attempts WHERE id = ?", [$attemptId]
        )['quiz_id']);

        $passed = $score >= ($quiz['passing_score'] ?? 70) ? 1 : 0;

        $this->execute(
            "UPDATE quiz_attempts SET score = ?, passed = ?, submitted_at = NOW() WHERE id = ?",
            [$score, $passed, $attemptId]
        );

        return $score;
    }
}
