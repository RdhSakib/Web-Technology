
-- Add course approval status
ALTER TABLE courses
ADD COLUMN status ENUM('pending','approved','rejected')
DEFAULT 'pending',
ADD COLUMN approval_note TEXT NULL,
ADD COLUMN approved_by INT NULL;

-- Existing courses should remain available
UPDATE courses SET status='approved';

-- Track lesson completion
CREATE TABLE lesson_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    lesson_id INT NOT NULL,
    completed TINYINT DEFAULT 0,
    completed_at TIMESTAMP NULL,
    UNIQUE(student_id, lesson_id),

    FOREIGN KEY (student_id) REFERENCES users(id)
        ON DELETE CASCADE,

    FOREIGN KEY (lesson_id) REFERENCES lessons(id)
        ON DELETE CASCADE
);
