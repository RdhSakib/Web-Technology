
<?php require "views/layouts/header.php"; ?>

<div class="card">
    <h1><?= htmlspecialchars($course['title']) ?></h1>

    <p><?= htmlspecialchars($course['description']) ?></p>

    <p>Category: <?= htmlspecialchars($course['category'] ?? '') ?></p>

    <p>Instructor:
        <?= htmlspecialchars($course['instructor'] ?? 'Not assigned') ?>
    </p>

    <?php if (isset($_SESSION['user']) &&
              $_SESSION['user']['role'] == 'student'): ?>

        <form action="index.php?page=enroll" method="POST">
            <input type="hidden" name="course_id"
                   value="<?= $course['id'] ?>">

            <button class="btn" type="submit">
                Enroll Now
            </button>
        </form>

    <?php elseif (!isset($_SESSION['user'])): ?>

        <a href="index.php?page=login" class="btn">
            Login to Enroll
        </a>

    <?php endif; ?>
</div>

<?php require "views/layouts/footer.php"; ?>
