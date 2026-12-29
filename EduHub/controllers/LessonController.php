
<?php
require_once "models/Lesson.php";
require_once "models/Course.php";
require_once "helpers/auth.php";

class LessonController {
    private $lesson;
    private $course;

    public function __construct() {
        $this->lesson = new Lesson();
        $this->course = new Course();
    }

    private function checkInstructor($id) {
        requireRole('instructor');

        $course = $this->course->getById($id);

        if (!$course ||
            $course['instructor_id'] != $_SESSION['user']['id']) {
            die("Access denied.");
        }

        return $course;
    }

    public function manage() {
        $id = intval($_GET['id']);
        $course = $this->checkInstructor($id);

        $lessons = $this->lesson->getByCourse($id);

        require "views/dashboard/manage-lessons.php";
    }

    public function add() {
        $id = intval($_GET['id']);
        $course = $this->checkInstructor($id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->lesson->add(
                $id,
                $_POST['title'],
                $_POST['content'],
                $_POST['video_url']
            );

            header("Location: index.php?page=manage-lessons&id=$id");
            exit;
        }

        require "views/dashboard/add-lesson.php";
    }

    public function edit() {
        $lessonId = intval($_GET['id']);
        $lesson = $this->lesson->getById($lessonId);

        if (!$lesson) {
            die("Lesson not found.");
        }

        $course = $this->checkInstructor($lesson['course_id']);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->lesson->update(
                $lessonId,
                $_POST['title'],
                $_POST['content'],
                $_POST['video_url']
            );

            header("Location: index.php?page=manage-lessons&id=".$lesson['course_id']);
            exit;
        }

        require "views/dashboard/edit-lesson.php";
    }

    public function delete() {
        requireRole('instructor');

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            die("Invalid request.");
        }

        $lessonId = intval($_POST['id']);
        $lesson = $this->lesson->getById($lessonId);

        if (!$lesson) {
            die("Lesson not found.");
        }

        $this->checkInstructor($lesson['course_id']);

        $this->lesson->delete($lessonId);

        header("Location: index.php?page=manage-lessons&id=".$lesson['course_id']);
        exit;
    }
}
?>
