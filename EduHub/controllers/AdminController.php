
<?php
require_once "config/database.php";
require_once "helpers/auth.php";

class AdminController {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function users() {
        requireRole('admin');

        $users = $this->conn->query(
            "SELECT id,name,email,role FROM users ORDER BY id"
        )->fetchAll(PDO::FETCH_ASSOC);

        require "views/dashboard/users.php";
    }

    public function changeRole() {
        requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            die("Invalid request.");
        }

        $stmt = $this->conn->prepare(
            "UPDATE users SET role=? WHERE id=?"
        );

        $stmt->execute([
            $_POST['role'],
            $_POST['id']
        ]);

        header("Location: index.php?page=users");
        exit;
    }

    public function deleteUser() {
        requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            die("Invalid request.");
        }

        $id = intval($_POST['id']);

        if ($id == $_SESSION['user']['id']) {
            die("You cannot delete your own account.");
        }

        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id=?"
        );

        $stmt->execute([$id]);

        header("Location: index.php?page=users");
        exit;
    }
}
?>
