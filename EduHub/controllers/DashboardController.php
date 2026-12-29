
<?php

require_once "controllers/EnrollmentController.php";
require_once "models/Course.php";
require_once "models/Enrollment.php";
require_once "config/database.php";
require_once "helpers/auth.php";

class DashboardController {
    public function index() {
        requireLogin();

        $role = $_SESSION['user']['role'];

        if ($role == 'student') {
            $controller = new EnrollmentController();
            $controller->myCourses();
        }
        elseif ($role == 'instructor') {
            $course = new Course();

            $courses = $course->getInstructorCourses(
                $_SESSION['user']['id']
            );

            require "views/dashboard/instructor.php";
        }
        elseif ($role == 'admin') {
            $db = new Database();
            $conn = $db->connect();

            $courses = $conn->query(
                "SELECT * FROM courses"
            )->fetchAll(PDO::FETCH_ASSOC);

            require "views/dashboard/admin.php";
        }
        elseif ($role == 'moderator') {
            $db = new Database();
            $conn = $db->connect();

            $courses = $conn->query(
                "SELECT * FROM courses"
            )->fetchAll(PDO::FETCH_ASSOC);

            require "views/dashboard/moderator.php";
        }
    }
}
?>
