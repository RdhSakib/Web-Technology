
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {
    if (!isset($_SESSION['user'])) {
        header("Location: index.php?page=login");
        exit;
    }
}

function requireRole($role) {
    requireLogin();

    if ($_SESSION['user']['role'] != $role) {
        die("Access denied.");
    }
}
?>
