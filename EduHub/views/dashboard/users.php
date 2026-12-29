
<?php require "views/layouts/header.php"; ?>

<h2>Manage Users</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Action</th>
    </tr>

    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['name']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['role']) ?></td>

        <td>
            <form method="POST" action="index.php?page=change-role">
                <input type="hidden" name="id" value="<?= $u['id'] ?>">

                <select name="role">
                    <option value="student">Student</option>
                    <option value="instructor">Instructor</option>
                    <option value="admin">Admin</option>
                    <option value="moderator">Moderator</option>
                </select>

                <button class="btn">Update Role</button>
            </form>

            <form method="POST" action="index.php?page=delete-user"
                  onsubmit="return confirm('Delete this user?')">
                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                <button class="btn danger">Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require "views/layouts/footer.php"; ?>
