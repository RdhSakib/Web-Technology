
<?php require "views/layouts/header.php"; ?>

<h2>Moderator Dashboard</h2>

<p>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?></p>

<a href="index.php?page=approvals" class="btn">
    Review Pending Courses
</a>

<h3>Available Courses</h3>

<div class="course-grid">

<?php foreach ($courses as $c): ?>

    <div class="card">
        <h3><?= htmlspecialchars($c['title']) ?></h3>

        <p><?= htmlspecialchars($c['description']) ?></p>

        <p>Category: <?= htmlspecialchars($c['category'] ?? '') ?></p>

    </div>

<?php endforeach; ?>

</div>

<?php require "views/layouts/footer.php"; ?>
