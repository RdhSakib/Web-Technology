
<?php require "views/layouts/header.php"; ?>

<div class="form-box">
    <h2>Add Lesson</h2>

    <form method="POST">

        <label>Lesson Title</label>
        <input type="text" name="title" required>

        <label>Lesson Content</label>
        <textarea name="content" required></textarea>

        <label>Video URL (Optional)</label>
        <input type="url" name="video_url">

        <button class="btn">Save Lesson</button>
    </form>
</div>

<?php require "views/layouts/footer.php"; ?>
