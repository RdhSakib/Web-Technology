
<?php
require_once "models/Lesson.php";
require_once "models/LessonProgress.php";
require_once "config/database.php";
require_once "helpers/auth.php";

class StudentLessonController {
    private $lesson;
    private $progress;
    private $conn;

    public function __construct() {
        $this->lesson = new Lesson();
        $this->progress = new LessonProgress();

        $db = new Database();
        $this->conn = $db->connect();
    }

    public function view() {
        requireRole('student');

        $courseId = intval($_GET['id']);

        $stmt = $this->conn->prepare(
            "SELECT id FROM enrollments
             WHERE student_id=? AND course_id=?"
        );

        $stmt->execute([
            $_SESSION['user']['id'], $courseId
        ]);

        if (!$stmt->fetch()) {
            die("You must enroll in this course first.");
        }

        $lessons = $this->lesson->getByCourse($courseId);

        $completed = $this->progress->getCompleted(
            $_SESSION['user']['id'], $courseId
        );

        $total = $this->progress->getTotal($courseId);

        $percentage = $total > 0
            ? round(($completed / $total) * 100)
            : 0;
			
		$stmt = $this->conn->prepare(
        "UPDATE enrollments SET progress=?
        WHERE student_id=? AND course_id=?"
        );

        $stmt->execute([
        $percentage,
        $_SESSION['user']['id'],
        $courseId
    ]);

        require "views/dashboard/student-lessons.php";
    }

    public function complete() {
        requireRole('student');

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            die("Invalid request.");
        }

        $lessonId = intval($_POST['lesson_id']);

        $lesson = $this->lesson->getById($lessonId);

        if (!$lesson) {
            die("Lesson not found.");
        }

        $stmt = $this->conn->prepare(
            "SELECT id FROM enrollments
             WHERE student_id=? AND course_id=?"
        );

        $stmt->execute([
            $_SESSION['user']['id'], $lesson['course_id']
        ]);

        if (!$stmt->fetch()) {
            die("Not enrolled.");
        }

        $this->progress->completed(
            $_SESSION['user']['id'], $lessonId
        );

        header("Location: index.php?page=student-lessons&id=".$lesson['course_id']);
        exit;
    }
}
?>
