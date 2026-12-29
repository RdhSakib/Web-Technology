
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>EduHub - Online Learning</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">EduHub</a>

    <nav>
        <a href="index.php?page=home">Home</a>

<a href="index.php?page=courses">Courses</a>

<?php if (isset($_SESSION['user'])): ?>

    <a href="index.php?page=dashboard">Dashboard</a>

    <a href="index.php?page=logout">Logout</a>

<?php else: ?>

    <a href="index.php?page=login">Login</a>

    <a href="index.php?page=register">Register</a>

<?php endif; ?>
    </nav>
</header>

<div class="container">
