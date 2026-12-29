
<?php require "views/layouts/header.php"; ?>

<h2>Instructor Dashboard</h2>

<p>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?></p>

<a href="index.php?page=submit-course" class="btn">
    Submit New Course
</a>

<h3>My Courses</h3>

<div class="course-grid">

<?php foreach ($courses as $c): ?>

    <div class="card">
        <h3><?= htmlspecialchars($c['title']) ?></h3>

        <p><?= htmlspecialchars($c['description']) ?></p>
	

        <p>Status:
		   <?= htmlspecialchars($c['status']) ?>
		</p>

        <a href="index.php?page=details&id=<?= $c['id'] ?>"
           class="btn">View</a>
		   
		<a href="index.php?page=manage-lessons&id=<?= $c['id'] ?>"
           class="btn">Manage Lessons</a>   
    </div>
	
	

<?php endforeach; ?>

</div>

<?php require "views/layouts/footer.php"; ?>
