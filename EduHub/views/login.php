
<?php require "views/layouts/header.php"; ?>

<div class="form-box">
    <h2>Login to EduHub</h2>

    <?php if (isset($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" onsubmit="return validateLogin()">

        <label>Email</label>
        <input type="email" id="email" name="email" required>

        <label>Password</label>
        <input type="password" id="password" name="password" required>

        <button class="btn">Login</button>
    </form>

    <p>Don't have an account?
        <a href="index.php?page=register">Register</a>
    </p>
</div>

<?php require "views/layouts/footer.php"; ?>
