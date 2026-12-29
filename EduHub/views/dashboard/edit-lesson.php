
<?php require "views/layouts/header.php"; ?>

<div class="form-box">
    <h2>Edit Lesson</h2>

    <form method="POST">

        <label>Title</label>
        <input type="text" name="title"
               value="<?= htmlspecialchars($lesson['title']) ?>" required>

        <label>Content</label>
        <textarea name="content" required><?= htmlspecialchars($lesson['content']) ?></textarea>

        <label>Video URL</label>
        <input type="url" name="video_url"
               value="<?= htmlspecialchars($lesson['video_url'] ?? '') ?>">

        <button class="btn">Update Lesson</button>
    </form>
</div>

<?php require "views/layouts/footer.php"; ?>
