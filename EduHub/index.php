
<?php
session_start();

require_once "controllers/StudentLessonController.php";
require_once "controllers/LessonController.php";
require_once "controllers/AuthController.php";
require_once "controllers/CourseController.php";
require_once "controllers/EnrollmentController.php";
require_once "controllers/DashboardController.php";
require_once "controllers/AdminController.php";
require_once "controllers/ApprovalController.php";

$page = $_GET['page'] ?? 'home';

switch ($page) {

    case 'home':
         require_once "models/Course.php";
         $course = new Course();
         $courses = $course->getAll();
         require "views/home.php";
         break;

    case 'courses':
        (new CourseController())->index();
        break;

    case 'details':
        (new CourseController())->details();
        break;

    case 'register':
        (new AuthController())->register();
        break;

    case 'login':
        (new AuthController())->login();
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    case 'dashboard':
        (new DashboardController())->index();
        break;

    case 'enroll':
        (new EnrollmentController())->enroll();
        break;

    case 'add-course':
        (new CourseController())->add();
        break;

    case 'edit-course':
        (new CourseController())->edit();
        break;

    case 'delete-course':
        (new CourseController())->delete();
        break;

    case 'users':
        (new AdminController())->users();
        break;

    case 'change-role':
        (new AdminController())->changeRole();
        break;

    case 'delete-user':
        (new AdminController())->deleteUser();
        break;
		
	
    case 'manage-lessons':
        (new LessonController())->manage();
        break;

    case 'add-lesson':
        (new LessonController())->add();
        break;

    case 'edit-lesson':
        (new LessonController())->edit();
        break;

    case 'delete-lesson':
        (new LessonController())->delete();
        break;
	  
	case 'student-lessons':
        (new StudentLessonController())->view();
        break;

    case 'complete-lesson':
        (new StudentLessonController())->complete();
        break;
		
	case 'approvals':
        (new ApprovalController())->index();
        break;

    case 'approve-course':
        (new ApprovalController())->approve();
        break;

    case 'reject-course':
        (new ApprovalController())->reject();
        break;
		
	case 'submit-course':
        (new CourseController())->submit();
        break;
	
    default:
        echo "Page not found.";
}
?>
