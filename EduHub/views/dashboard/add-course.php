
<?php require "views/layouts/header.php"; ?>

<div class="form-box">
    <h2>Add New Course</h2>

    <form method="POST">

        <label>Course Title</label>
        <input type="text" name="title" required>

        <label>Description</label>
        <textarea name="description" required></textarea>

        <label>Category</label>
        <input type="text" name="category" required>

        <label>Instructor ID (optional)</label>
        <input type="number" name="instructor_id">

        <button class="btn">Add Course</button>

    </form>
</div>

<?php require "views/layouts/footer.php"; ?>
