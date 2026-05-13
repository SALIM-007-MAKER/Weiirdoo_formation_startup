-- ============================================================
-- Weiirdoo LMS – Database Schema
-- ============================================================
CREATE DATABASE IF NOT EXISTS weiirdoo_lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE weiirdoo_lms;

-- ── Users ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(150)  NOT NULL,
    email         VARCHAR(180)  NOT NULL UNIQUE,
    password      VARCHAR(255)  NOT NULL,
    role          ENUM('admin','formateur','stagiaire') NOT NULL DEFAULT 'stagiaire',
    avatar        VARCHAR(255)  NULL,
    bio           TEXT          NULL,
    is_active     TINYINT(1)    NOT NULL DEFAULT 1,
    reset_token   VARCHAR(100)  NULL,
    reset_expires DATETIME      NULL,
    created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role  (role)
) ENGINE=InnoDB;

-- ── Courses ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS courses (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    formateur_id  INT UNSIGNED  NOT NULL,
    title         VARCHAR(255)  NOT NULL,
    slug          VARCHAR(255)  NOT NULL UNIQUE,
    description   TEXT          NULL,
    thumbnail     VARCHAR(255)  NULL,
    level         ENUM('debutant','intermediaire','avance') DEFAULT 'debutant',
    duration_hours DECIMAL(5,1) DEFAULT 0,
    status        ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
    created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (formateur_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_formateur (formateur_id)
) ENGINE=InnoDB;

-- ── Modules ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS modules (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id     INT UNSIGNED  NOT NULL,
    title         VARCHAR(255)  NOT NULL,
    description   TEXT          NULL,
    position      SMALLINT      NOT NULL DEFAULT 0,
    created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    INDEX idx_course (course_id)
) ENGINE=InnoDB;

-- ── Lessons ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS lessons (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    module_id     INT UNSIGNED  NOT NULL,
    title         VARCHAR(255)  NOT NULL,
    content       TEXT          NULL,
    video_url     VARCHAR(500)  NULL,
    video_platform ENUM('youtube','vimeo','cloudinary','other') DEFAULT 'youtube',
    duration_min  SMALLINT      DEFAULT 0,
    resources     JSON          NULL,
    position      SMALLINT      NOT NULL DEFAULT 0,
    is_preview    TINYINT(1)    DEFAULT 0,
    created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE,
    INDEX idx_module (module_id)
) ENGINE=InnoDB;

-- ── Enrollments ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS enrollments (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED  NOT NULL,
    course_id     INT UNSIGNED  NOT NULL,
    enrolled_at   DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at  DATETIME      NULL,
    UNIQUE KEY uq_enrollment (user_id, course_id),
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── Lesson Progress ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS lesson_progress (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED  NOT NULL,
    lesson_id     INT UNSIGNED  NOT NULL,
    watched_sec   INT           DEFAULT 0,
    completed     TINYINT(1)    DEFAULT 0,
    completed_at  DATETIME      NULL,
    UNIQUE KEY uq_lesson_progress (user_id, lesson_id),
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── Quizzes ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS quizzes (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    module_id     INT UNSIGNED  NOT NULL,
    title         VARCHAR(255)  NOT NULL,
    passing_score TINYINT       NOT NULL DEFAULT 70,
    time_limit    SMALLINT      NULL COMMENT 'minutes, null = unlimited',
    created_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── Quiz Questions ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS quiz_questions (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    quiz_id       INT UNSIGNED  NOT NULL,
    question      TEXT          NOT NULL,
    type          ENUM('qcm','true_false','open') NOT NULL DEFAULT 'qcm',
    points        TINYINT       NOT NULL DEFAULT 1,
    position      SMALLINT      DEFAULT 0,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── Quiz Options ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS quiz_options (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    question_id   INT UNSIGNED  NOT NULL,
    option_text   TEXT          NOT NULL,
    is_correct    TINYINT(1)    DEFAULT 0,
    FOREIGN KEY (question_id) REFERENCES quiz_questions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── Quiz Attempts ────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS quiz_attempts (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED  NOT NULL,
    quiz_id       INT UNSIGNED  NOT NULL,
    score         DECIMAL(5,2)  DEFAULT 0,
    passed        TINYINT(1)    DEFAULT 0,
    started_at    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    submitted_at  DATETIME      NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)   ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE,
    INDEX idx_user_quiz (user_id, quiz_id)
) ENGINE=InnoDB;

-- ── Quiz Answers ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS quiz_answers (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    attempt_id    INT UNSIGNED  NOT NULL,
    question_id   INT UNSIGNED  NOT NULL,
    selected_option_id INT UNSIGNED NULL,
    open_answer   TEXT          NULL,
    is_correct    TINYINT(1)    NULL,
    FOREIGN KEY (attempt_id)  REFERENCES quiz_attempts(id)  ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES quiz_questions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── Certificates ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS certificates (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED  NOT NULL,
    course_id       INT UNSIGNED  NOT NULL,
    verify_code     VARCHAR(64)   NOT NULL UNIQUE,
    integrity_hash  VARCHAR(64)   NULL,
    issued_at       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    pdf_path        VARCHAR(255)  NULL,
    UNIQUE KEY uq_cert (user_id, course_id),
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Migration si la table existe déjà :
-- ALTER TABLE certificates ADD COLUMN integrity_hash VARCHAR(64) NULL AFTER verify_code;

-- ── Additional indexes for performance ──────────────────────
CREATE INDEX IF NOT EXISTS idx_quiz_attempts_user ON quiz_attempts (user_id);
CREATE INDEX IF NOT EXISTS idx_enrollments_user   ON enrollments   (user_id);
CREATE INDEX IF NOT EXISTS idx_enrollments_course ON enrollments   (course_id);
CREATE INDEX IF NOT EXISTS idx_lp_user_lesson     ON lesson_progress (user_id, lesson_id);
CREATE INDEX IF NOT EXISTS idx_cert_code          ON certificates  (verify_code);

-- ── Default Admin ────────────────────────────────────────────
-- Password for all: 'password'
INSERT IGNORE INTO users (name, email, password, role) VALUES
('Administrateur', 'admin@weiirdoo.com',       '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'admin'),
('Jean Formateur', 'formateur@weiirdoo.com',   '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'formateur'),
('Marie Stagiaire', 'stagiaire@weiirdoo.com',  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'stagiaire');
