
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User | SwiftBox</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/users.css">
</head>
<body>

<?php require 'views/layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="users-header">
        <div>
            <h1>Edit User</h1>
            <p>Update account details and access permissions.</p>
        </div>
        <a href="index.php?page=users" class="btn-secondary">Back to Users</a>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert error">
            Please check the information entered. A new password must contain at least 8 characters.
        </div>
    <?php endif; ?>

    <div class="user-form-card">
        <form method="POST" action="index.php?page=user_update">
            <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required
                       value="<?= htmlspecialchars($user['name']) ?>">
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required
                       value="<?= htmlspecialchars($user['email']) ?>">
            </div>

            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="password" minlength="8"
                       placeholder="Leave blank to keep current password">
            </div>

            <div class="form-group">
                <label>Account Role</label>
                <select name="role" required>
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>
                        Administrator
                    </option>
                    <option value="staff" <?= $user['role'] === 'staff' ? 'selected' : '' ?>>
                        Staff
                    </option>
                </select>
            </div>

            <div class="form-actions">
                <a href="index.php?page=users" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
