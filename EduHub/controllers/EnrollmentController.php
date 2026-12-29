
<?php
require_once "models/Enrollment.php";
require_once "helpers/auth.php";

class EnrollmentController {
    private $enrollment;

    public function __construct() {
        $this->enrollment = new Enrollment();
    }

    public function enroll() {
        requireRole('student');

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            die("Invalid request.");
        }

        $course = intval($_POST['course_id']);

        $this->enrollment->enroll(
            $_SESSION['user']['id'],
            $course
        );

        header("Location: index.php?page=dashboard");
        exit;
    }

    public function myCourses() {
        requireRole('student');

        $courses = $this->enrollment->getMyCourses(
            $_SESSION['user']['id']
        );

        require "views/dashboard/student.php";
    }
}
?>
