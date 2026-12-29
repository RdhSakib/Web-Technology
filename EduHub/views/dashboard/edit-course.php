
<?php require "views/layouts/header.php"; ?>

<div class="form-box">
    <h2>Edit Course</h2>

    <form method="POST">

        <label>Title</label>
        <input type="text" name="title"
               value="<?= htmlspecialchars($course['title']) ?>" required>

        <label>Description</label>
        <textarea name="description" required><?= htmlspecialchars($course['description']) ?></textarea>

        <label>Category</label>
        <input type="text" name="category"
               value="<?= htmlspecialchars($course['category'] ?? '') ?>">

        <button class="btn">Update Course</button>

    </form>
</div>

<?php require "views/layouts/footer.php"; ?>
