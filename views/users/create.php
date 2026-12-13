
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User | SwiftBox</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/users.css">
</head>
<body>

<?php require 'views/layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="users-header">
        <div>
            <h1>Add New User</h1>
            <p>Create an account for a SwiftBox employee.</p>
        </div>
        <a href="index.php?page=users" class="btn-secondary">Back to Users</a>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert error">
            Please check the information. Passwords must contain at least 8 characters, and the email must be valid.
        </div>
    <?php endif; ?>

    <div class="user-form-card">
        <form method="POST" action="index.php?page=user_store">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                       placeholder="Enter full name">
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       placeholder="Enter email address">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" minlength="8" required
                       placeholder="Minimum 8 characters">
            </div>

            <div class="form-group">
                <label>Account Role</label>
                <select name="role" required>
                    <option value="">Select a role</option>
                    <option value="admin">Administrator</option>
                    <option value="staff">Staff</option>
                </select>
            </div>

            <div class="form-actions">
                <a href="index.php?page=users" class="btn-secondary">Cancel</a>
                <button type="submit" class="btn-primary">Create User</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
