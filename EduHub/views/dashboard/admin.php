
<?php require "views/layouts/header.php"; ?>

<h2>Admin Dashboard</h2>

<p>Welcome, <?= htmlspecialchars($_SESSION['user']['name']) ?></p>

<a href="index.php?page=add-course" class="btn">
    Add New Course
</a>

<a href="index.php?page=users" class="btn">
    Manage Users
</a>

<h3>All Courses</h3>

<div class="course-grid">

<?php foreach ($courses as $c): ?>

    <div class="card">
        <h3><?= htmlspecialchars($c['title']) ?></h3>

        <p><?= htmlspecialchars($c['description']) ?></p>

        <a href="index.php?page=edit-course&id=<?= $c['id'] ?>"
           class="btn">Edit</a>

        <form method="POST" action="index.php?page=delete-course"
              onsubmit="return confirm('Delete this course?')">

            <input type="hidden" name="id" value="<?= $c['id'] ?>">

            <button class="btn danger">Delete</button>
        </form>
    </div>

<?php endforeach; ?>

</div>

<?php require "views/layouts/footer.php"; ?>
