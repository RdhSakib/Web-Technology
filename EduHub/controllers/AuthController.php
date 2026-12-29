
<?php
require_once "models/User.php";

class AuthController {
    private $user;

    public function __construct() {
        $this->user = new User();
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            try {
                $this->user->register(
                    $_POST['name'],
                    $_POST['email'],
                    $_POST['password']
                );

                header("Location: index.php?page=login");
                exit;
            } catch (PDOException $e) {
                $error = "Email already exists.";
            }
        }

        require "views/register.php";
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = $this->user->login(
                $_POST['email'],
                $_POST['password']
            );

            if ($user) {
                session_regenerate_id(true);
                $_SESSION['user'] = $user;

                header("Location: index.php?page=dashboard");
                exit;
            }

            $error = "Invalid email or password.";
        }

        require "views/login.php";
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
?>
