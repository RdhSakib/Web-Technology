
<?php require "views/layouts/header.php"; ?>

<div class="form-box">
    <h2>Create Account</h2>

    <?php if (isset($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" onsubmit="return validateRegister()">

        <label>Full Name</label>
        <input type="text" id="name" name="name" required>

        <label>Email</label>
        <input type="email" id="email" name="email" required>

        <label>Password</label>
        <input type="password" id="password" name="password"
               minlength="6" required>

        <button class="btn">Register</button>
    </form>

    <p>Already registered?
        <a href="index.php?page=login">Login</a>
    </p>
</div>

<?php require "views/layouts/footer.php"; ?>
