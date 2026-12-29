
<?php require "views/layouts/header.php"; ?>

<h2>Explore Our Courses</h2>

<input type="text" id="searchCourse"
       placeholder="Search courses..." class="search">

<div class="course-grid" id="courseList">

<?php foreach ($courses as $c): ?>

    <div class="card course-card">
        <h3><?= htmlspecialchars($c['title']) ?></h3>

        <p><?= htmlspecialchars($c['description']) ?></p>

        <p>Category: <?= htmlspecialchars($c['category'] ?? '') ?></p>

        <p>Instructor:
            <?= htmlspecialchars($c['instructor'] ?? 'Not assigned') ?>
        </p>

        <a href="index.php?page=details&id=<?= $c['id'] ?>"
           class="btn">View Details</a>
    </div>

<?php endforeach; ?>

</div>

<?php require "views/layouts/footer.php"; ?>
