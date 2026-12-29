
<?php require "views/layouts/header.php"; ?>

<div class="form-box">
    <h2>Submit a New Course</h2>

    <p>Your course will be reviewed by a moderator.</p>

    <form method="POST" action="index.php?page=submit-course">

        <label>Course Title</label>
        <input type="text" name="title" required>

        <label>Description</label>
        <textarea name="description" required></textarea>

        <label>Category</label>
        <input type="text" name="category" required>

        <button class="btn">Submit for Approval</button>
    </form>
</div>

<?php require "views/layouts/footer.php"; ?>
