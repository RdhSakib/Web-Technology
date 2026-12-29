
CREATE DATABASE eduhub;
USE eduhub;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student','instructor','admin','moderator')
    DEFAULT 'student'
);

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    instructor_id INT NULL,
    price DECIMAL(10,2) DEFAULT 0,
    image VARCHAR(255) DEFAULT 'default.jpg',
    FOREIGN KEY (instructor_id) REFERENCES users(id)
    ON DELETE SET NULL
);

CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    progress INT DEFAULT 0,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(student_id, course_id),
    FOREIGN KEY (student_id) REFERENCES users(id)
    ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id)
    ON DELETE CASCADE
);

CREATE TABLE lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    content TEXT,
    video_url VARCHAR(255),
    FOREIGN KEY (course_id) REFERENCES courses(id)
    ON DELETE CASCADE
);

CREATE TABLE course_reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    rating INT,
    comment TEXT,
    FOREIGN KEY (student_id) REFERENCES users(id)
    ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id)
    ON DELETE CASCADE
);

-- Demo courses
INSERT INTO courses(title, description, category, price)
VALUES
('Web Development',
 'Learn HTML, CSS, JavaScript and PHP.',
 'Programming', 0),
('Python Programming',
 'Learn Python from beginner to advanced.',
 'Programming', 0),
('Database Management',
 'Learn SQL and database design.',
 'Database', 0),
('Graphic Design',
 'Learn creative design fundamentals.',
 'Design', 0);
