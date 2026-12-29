
<?php require "views/layouts/header.php"; ?>

<h2>Course Approval Panel</h2>

<p>Review submitted courses before they become available to students.</p>

<?php if (empty($courses)): ?>

    <div class="card">
        <p>No pending courses to review.</p>
    </div>

<?php endif; ?>

<?php foreach ($courses as $c): ?>

<div class="card">

    <h3><?= htmlspecialchars($c['title']) ?></h3>

    <p><?= htmlspecialchars($c['description']) ?></p>

    <p>Category: <?= htmlspecialchars($c['category'] ?? '') ?></p>

    <p>Instructor:
        <?= htmlspecialchars($c['instructor'] ?? 'Unknown') ?>
    </p>

    <form method="POST" action="index.php?page=approve-course">

        <input type="hidden" name="id" value="<?= $c['id'] ?>">

        <button class="btn">Approve Course</button>
    </form>

    <form method="POST" action="index.php?page=reject-course">

        <input type="hidden" name="id" value="<?= $c['id'] ?>">

        <label>Rejection Reason</label>

        <textarea name="note" required></textarea>

        <button class="btn danger">Reject Course</button>
    </form>

</div>

<?php endforeach; ?>

<?php require "views/layouts/footer.php"; ?>
