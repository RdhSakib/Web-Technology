
<?php require "views/layouts/header.php"; ?>

<h2>Manage Lessons</h2>

<h3><?= htmlspecialchars($course['title']) ?></h3>

<a href="index.php?page=add-lesson&id=<?= $course['id'] ?>"
   class="btn">Add New Lesson</a>

<div class="course-grid">

<?php foreach ($lessons as $l): ?>

<div class="card">
    <h3><?= htmlspecialchars($l['title']) ?></h3>

    <p><?= htmlspecialchars(substr($l['content'],0,100)) ?></p>

    <a href="index.php?page=edit-lesson&id=<?= $l['id'] ?>"
       class="btn">Edit</a>

    <form method="POST" action="index.php?page=delete-lesson"
          onsubmit="return confirm('Delete this lesson?')">

        <input type="hidden" name="id" value="<?= $l['id'] ?>">

        <button class="btn danger">Delete</button>
    </form>
</div>

<?php endforeach; ?>

</div>

<?php require "views/layouts/footer.php"; ?>
