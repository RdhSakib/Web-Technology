
<?php
require_once "config/database.php";

class Enrollment {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function enroll($student, $course) {
        $stmt = $this->conn->prepare(
            "INSERT IGNORE INTO enrollments(student_id,course_id)
             VALUES(?,?)"
        );

        return $stmt->execute([$student, $course]);
    }

    public function getMyCourses($student) {
        $stmt = $this->conn->prepare(
            "SELECT courses.*, enrollments.progress
             FROM enrollments
             JOIN courses ON enrollments.course_id=courses.id
             WHERE enrollments.student_id=?"
        );

        $stmt->execute([$student]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudents($course) {
        $stmt = $this->conn->prepare(
            "SELECT users.name, users.email
             FROM enrollments
             JOIN users ON enrollments.student_id=users.id
             WHERE enrollments.course_id=?"
        );

        $stmt->execute([$course]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
