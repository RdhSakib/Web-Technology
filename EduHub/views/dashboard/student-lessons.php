
<?php require "views/layouts/header.php"; ?>

<h2>Course Lessons</h2>

<h3>Course Progress: <?= $percentage ?>%</h3>

<div class="progress">
    <div style="width:<?= $percentage ?>%"></div>
</div>

<?php foreach ($lessons as $l): ?>

<div class="card">

    <h3><?= htmlspecialchars($l['title']) ?></h3>

    <p><?= nl2br(htmlspecialchars($l['content'])) ?></p>

    <?php if (!empty($l['video_url'])): ?>

        <a href="<?= htmlspecialchars($l['video_url']) ?>"
           target="_blank" rel="noopener"
           class="btn">Watch Video</a>

    <?php endif; ?>

    <form method="POST" action="index.php?page=complete-lesson">

        <input type="hidden" name="lesson_id"
               value="<?= $l['id'] ?>">

        <button class="btn">Mark Completed</button>
    </form>

</div>

<?php endforeach; ?>

<?php require "views/layouts/footer.php"; ?>
