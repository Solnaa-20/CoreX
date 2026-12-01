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
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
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
-- INSERT CHALLENGE DATA
-- =========================================
INSERT INTO challenges (
        challenge_id,
        lab_type,
        title,
        description,
        difficulty,
        points,
        answer_data,
        is_active
    )
VALUES (
        1,
        'logic',
        'Complete the Number Pattern',
        'Find the next number: 2, 4, 6, 8, ?',
        'beginner',
        10,
        '{"type": "text", "answer": "10"}',
        1
    ),
    (
        2,
        'logic',
        'Find the Shortest Person',
        'A is taller than B. B is taller than C. Who is the shortest?',
        'intermediate',
        20,
        '{"type": "text", "answer": "C"}',
        1
    ),
    (
        3,
        'logic',
        'Calendar Challenge',
        'If today is Tuesday, what day will it be in 10 days?',
        'advanced',
        30,
        '{"type": "text", "answer": "Friday"}',
        1
    ),
    (
        4,
        'cipher',
        'Caesar Cipher',
        'Encrypt CAT using a Caesar cipher with a shift of 1.',
        'beginner',
        10,
        '{"type": "text", "answer": "DBU"}',
        1
    ),
    (
        5,
        'cipher',
        'Reverse the Message',
        'Decrypt this reversed message: XEROC. What is the original word?',
        'intermediate',
        20,
        '{"type": "text", "answer": "COREX"}',
        1
    ),
    (
        6,
        'cipher',
        'Binary Character',
        'Convert the binary value 01000011 into its ASCII character.',
        'advanced',
        30,
        '{"type": "text", "answer": "C"}',
        1
    ),
    (
        7,
        'algorithm',
        'Basic Calculation',
        'Calculate 3 * 4 + 2 using normal arithmetic precedence.',
        'beginner',
        10,
        '{"type": "text", "answer": "14"}',
        1
    ),
    (
        8,
        'algorithm',
        'Loop Counter',
        'A loop runs from i = 1 to i = 5 inclusive. How many times does it execute?',
        'intermediate',
        20,
        '{"type": "text", "answer": "5"}',
        1
    ),
    (
        9,
        'algorithm',
        'Factorial Challenge',
        'Calculate the factorial of 5.',
        'advanced',
        30,
        '{"type": "text", "answer": "120"}',
        1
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
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (challenge_id) REFERENCES challenges(challenge_id) ON DELETE CASCADE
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
-- INSERT ACHIEVEMENT DATA
-- =========================================
INSERT INTO achievements (achievement_id, name, description, criteria)
VALUES (
        1,
        'First Challenge Completed',
        'Complete your first challenge successfully.',
        'Complete at least 1 challenge'
    ),
    (
        2,
        'Century Club',
        'Earn 100 points from challenges.',
        'Earn at least 100 points'
    ),
    (
        3,
        'Challenge Master',
        'Complete five challenges successfully.',
        'Complete at least 5 challenges'
    ),
    (
        4,
        'Challenge Champion',
        'Earn 500 points from challenges.',
        'Earn at least 500 points'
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
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (achievement_id) REFERENCES achievements(achievement_id) ON DELETE CASCADE
);