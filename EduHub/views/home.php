
<?php require "views/layouts/header.php"; ?>

<section class="hero">
    <h1>Learn Anything, Anywhere</h1>

    <p>
        Welcome to EduHub. Explore courses, learn new skills
        and build your future.
    </p>

    <a href="index.php?page=courses" class="btn">
        Explore Courses
    </a>
</section>

<h2 class="section-title">Popular Courses</h2>



<div class="course-grid">

<?php if (!empty($courses)): ?>

    <?php foreach ($courses as $c): ?>

        <div class="card">

            <h3><?= htmlspecialchars($c['title']) ?></h3>

            <p><?= htmlspecialchars($c['description']) ?></p>

            <a href="index.php?page=details&id=<?= $c['id'] ?>"
               class="btn">
                View
            </a>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p>No courses available yet.</p>

<?php endif; ?>

</div>

<?php require "views/layouts/footer.php"; ?>
