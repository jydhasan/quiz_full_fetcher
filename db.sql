-- Create database
CREATE DATABASE IF NOT EXISTS eduquiz_db;
USE eduquiz_db;

-- Table for classes
CREATE TABLE classes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for subjects
CREATE TABLE subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_name VARCHAR(100) NOT NULL,
    class_id INT,
    icon VARCHAR(50),
    color VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    UNIQUE KEY unique_subject_class (subject_name, class_id)
);

-- Table for chapters
CREATE TABLE chapters (
    id INT PRIMARY KEY AUTO_INCREMENT,
    chapter_name VARCHAR(200) NOT NULL,
    subject_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

-- Table for questions
CREATE TABLE questions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    question_text TEXT NOT NULL,
    option1 TEXT NOT NULL,
    option2 TEXT NOT NULL,
    option3 TEXT NOT NULL,
    option4 TEXT NOT NULL,
    correct_answer INT NOT NULL CHECK (correct_answer BETWEEN 1 AND 4),
    explanation TEXT,
    chapter_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE CASCADE
);

-- Insert sample data
INSERT INTO classes (class_name, description) VALUES
('Class 6', 'Beginner Level - Build strong foundation with basic concepts'),
('Class 7', 'Intermediate Level - Expand your knowledge with advanced topics'),
('Class 8', 'Advanced Level - Prepare for higher classes with complex concepts'),
('Class 9', 'Foundation Level - Build strong base for board examinations'),
('Class 10', 'Board Level - Excel in your board exams with focused practice');

INSERT INTO subjects (subject_name, class_id, icon, color) VALUES
('Mathematics', 1, 'fas fa-calculator', '#4361ee'),
('Science', 1, 'fas fa-flask', '#3a0ca3'),
('English', 1, 'fas fa-book', '#4cc9f0'),
('Social Studies', 1, 'fas fa-globe-asia', '#f72585'),
('Mathematics', 2, 'fas fa-calculator', '#4361ee'),
('Science', 2, 'fas fa-flask', '#3a0ca3'),
('Mathematics', 3, 'fas fa-calculator', '#4361ee'),
('Science', 3, 'fas fa-flask', '#3a0ca3'),
('Mathematics', 4, 'fas fa-calculator', '#4361ee'),
('Science', 4, 'fas fa-flask', '#3a0ca3'),
('Mathematics', 5, 'fas fa-calculator', '#4361ee'),
('Science', 5, 'fas fa-flask', '#3a0ca3');

INSERT INTO chapters (chapter_name, subject_id) VALUES
('Number System', 1),
('Algebra', 1),
('Geometry', 1),
('Physics - Motion', 2),
('Chemistry - Matter', 2),
('Biology - Cell', 2);

INSERT INTO questions (question_text, option1, option2, option3, option4, correct_answer, explanation, chapter_id) VALUES
('What is the value of π (pi) approximately equal to?', '3.14', '2.71', '1.41', '1.61', 1, 'π (pi) is a mathematical constant representing the ratio of a circle''s circumference to its diameter. Its approximate value is 3.14.', 1),
('Which of the following is a prime number?', '1', '4', '11', '15', 3, 'A prime number is a natural number greater than 1 that has no positive divisors other than 1 and itself. 11 is prime because it can only be divided by 1 and 11.', 1),
('What is the square root of 64?', '6', '7', '8', '9', 3, 'The square root of a number is a value that, when multiplied by itself, gives the original number. 8 × 8 = 64, so the square root of 64 is 8.', 1);