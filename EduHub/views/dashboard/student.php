
<?php require "views/layouts/header.php"; ?>

<h2>Student Dashboard</h2>

<p>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?></p>

<h3>My Enrolled Courses</h3>

<div class="course-grid">

<?php foreach ($courses as $c): ?>

    <div class="card">
        <h3><?= htmlspecialchars($c['title']) ?></h3>

        <p><?= htmlspecialchars($c['description']) ?></p>

        <p>Progress: <?= $c['progress'] ?>%</p>

        <div class="progress">
            <div style="width:<?= $c['progress'] ?>%"></div>
        </div>

        <a href="index.php?page=details&id=<?= $c['id'] ?>"
           class="btn">View Course</a>
		   
		<a href="index.php?page=student-lessons&id=<?= $c['id'] ?>"
           class="btn">View Lessons</a>
    </div>

<?php endforeach; ?>

</div>

<?php require "views/layouts/footer.php"; ?>
