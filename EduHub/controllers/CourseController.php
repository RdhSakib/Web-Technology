
<?php
require_once "models/Course.php";
require_once "helpers/auth.php";

class CourseController {
    private $course;

    public function __construct() {
        $this->course = new Course();
    }

    public function index() {
        $courses = $this->course->getAll();
        require "views/courses.php";
    }

    public function details() {
        $id = intval($_GET['id']);
        $course = $this->course->getById($id);

        if (!$course) {
           die("Course not found.");
    }

        if ($course['status'] != 'approved') {
           requireLogin();

        if ($_SESSION['user']['role'] == 'student') {
            die("This course is not available.");
        }
    }

    require "views/course-details.php";
}

    public function add() {
        requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->course->add(
                $_POST['title'],
                $_POST['description'],
                $_POST['category'],
                $_POST['instructor_id'] ?: null
            );

            header("Location: index.php?page=dashboard");
            exit;
        }

        require "views/dashboard/add-course.php";
    }

    public function edit() {
        requireRole('admin');

        $id = intval($_GET['id']);
        $course = $this->course->getById($id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->course->update(
                $id,
                $_POST['title'],
                $_POST['description'],
                $_POST['category']
            );

            header("Location: index.php?page=dashboard");
            exit;
        }

        require "views/dashboard/edit-course.php";
    }
	
	
    public function submit() {
        requireRole('instructor');

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
           $this->course->add(
            $_POST['title'],
            $_POST['description'],
            $_POST['category'],
            $_SESSION['user']['id']
        );

        header("Location: index.php?page=dashboard");
        exit;
    }

    require "views/dashboard/submit-course.php";
}
  

    public function delete() {
        requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            die("Invalid request.");
        }

        $this->course->delete(intval($_POST['id']));

        header("Location: index.php?page=dashboard");
        exit;
    }
}
?>
