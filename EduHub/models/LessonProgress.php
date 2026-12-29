
<?php
require_once "config/database.php";

class LessonProgress {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function completed($student, $lesson) {
        $stmt = $this->conn->prepare(
            "INSERT INTO lesson_progress
             (student_id,lesson_id,completed,completed_at)
             VALUES(?,?,1,NOW())
             ON DUPLICATE KEY UPDATE
             completed=1, completed_at=NOW()"
        );

        return $stmt->execute([$student, $lesson]);
    }

    public function getCompleted($student, $course) {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*)
             FROM lesson_progress lp
             JOIN lessons l ON lp.lesson_id=l.id
             WHERE lp.student_id=?
             AND l.course_id=?
             AND lp.completed=1"
        );

        $stmt->execute([$student, $course]);
        return $stmt->fetchColumn();
    }

    public function getTotal($course) {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) FROM lessons WHERE course_id=?"
        );

        $stmt->execute([$course]);
        return $stmt->fetchColumn();
    }
}
?>
