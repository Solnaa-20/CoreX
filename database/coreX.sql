
CREATE DATABASE IF NOT EXISTS corex;
USE corex;

-- =========================================
-- 1. USERS TABLE
-- =========================================

CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- =========================================
-- 2. EXPERIMENTS TABLE
-- Stores students' saved lab experiments
-- =========================================

CREATE TABLE IF NOT EXISTS experiments (
    experiment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    lab_type VARCHAR(50) NOT NULL,
    title VARCHAR(150) NOT NULL,
    experiment_data JSON NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
);


-- =========================================
-- 3. CHALLENGES TABLE
-- Stores available learning challenges
-- =========================================

CREATE TABLE IF NOT EXISTS challenges (
    challenge_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lab_type VARCHAR(50) NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    difficulty VARCHAR(30),
    points INT DEFAULT 0,
    answer_data JSON,
    is_active BOOLEAN DEFAULT TRUE
);


-- =========================================
-- 4. SUBMISSIONS TABLE
-- Stores student challenge attempts
-- =========================================

CREATE TABLE IF NOT EXISTS submissions (
    submission_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    challenge_id INT UNSIGNED NOT NULL,
    result TEXT,
    score INT DEFAULT 0,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE,

    FOREIGN KEY (challenge_id)
        REFERENCES challenges(challenge_id)
        ON DELETE CASCADE
);


-- =========================================
-- 5. ACHIEVEMENTS TABLE
-- Stores available achievements
-- =========================================

CREATE TABLE IF NOT EXISTS achievements (
    achievement_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    criteria TEXT
);


-- =========================================
-- 6. USER_ACHIEVEMENTS TABLE
-- Tracks achievements earned by students
-- =========================================

CREATE TABLE IF NOT EXISTS user_achievements (
    user_id INT UNSIGNED NOT NULL,
    achievement_id INT UNSIGNED NOT NULL,
    earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (user_id, achievement_id),

    FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE,

    FOREIGN KEY (achievement_id)
        REFERENCES achievements(achievement_id)
        ON DELETE CASCADE
);
