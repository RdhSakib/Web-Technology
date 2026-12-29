
<?php
require_once "config/database.php";
require_once "helpers/auth.php";

class ApprovalController {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function index() {
        requireRole('moderator');

        $courses = $this->conn->query(
            "SELECT courses.*, users.name AS instructor
             FROM courses
             LEFT JOIN users ON courses.instructor_id=users.id
             WHERE courses.status='pending'
             ORDER BY courses.id DESC"
        )->fetchAll(PDO::FETCH_ASSOC);

        require "views/dashboard/approvals.php";
    }

    public function approve() {
        requireRole('moderator');

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            die("Invalid request.");
        }

        $stmt = $this->conn->prepare(
            "UPDATE courses
             SET status='approved',
                 approved_by=?
             WHERE id=? AND status='pending'"
        );

        $stmt->execute([
            $_SESSION['user']['id'],
            intval($_POST['id'])
        ]);

        header("Location: index.php?page=approvals");
        exit;
    }

    public function reject() {
        requireRole('moderator');

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            die("Invalid request.");
        }

        $stmt = $this->conn->prepare(
            "UPDATE courses
             SET status='rejected',
                 approval_note=?
             WHERE id=? AND status='pending'"
        );

        $stmt->execute([
            $_POST['note'],
            intval($_POST['id'])
        ]);

        header("Location: index.php?page=approvals");
        exit;
    }
}
?>
