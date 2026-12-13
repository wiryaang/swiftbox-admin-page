
<?php
$totalUsers = 0;
$adminCount = 0;
$staffCount = 0;

foreach ($users as $user) {
    $totalUsers++;

    if ($user['role'] === 'admin') {
        $adminCount++;
    } else {
        $staffCount++;
    }
}

$users->data_seek(0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | SwiftBox</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/users.css">
</head>
<body>

<?php require 'views/layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="users-header">
        <div>
            <h1>User Management</h1>
            <p>Manage SwiftBox system accounts and access roles.</p>
        </div>
        <a href="index.php?page=user_create" class="btn-primary">+ Add User</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert success">
            <?php
            $messages = [
                'created' => 'User created successfully.',
                'updated' => 'User updated successfully.',
                'deleted' => 'User deleted successfully.'
            ];
            echo htmlspecialchars($messages[$_GET['success']] ?? 'Action completed.');
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert error">
            <?php
            $errors = [
                'self_delete' => 'You cannot delete your own account.',
                'not_found' => 'User not found.',
                'failed' => 'The operation failed.',
                'invalid' => 'Please check the information entered.'
            ];
            echo htmlspecialchars($errors[$_GET['error']] ?? 'An error occurred.');
            ?>
        </div>
    <?php endif; ?>

    <div class="user-stats">
        <div class="stat-card">
            <span>Total Users</span>
            <h2><?= $totalUsers ?></h2>
        </div>
        <div class="stat-card">
            <span>Administrators</span>
            <h2><?= $adminCount ?></h2>
        </div>
        <div class="stat-card">
            <span>Staff Members</span>
            <h2><?= $staffCount ?></h2>
        </div>
    </div>

    <div class="user-table-card">
        <h2>System Users</h2>

        <div class="table-responsive">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Date Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($totalUsers > 0): ?>
                        <?php while ($user = $users->fetch_assoc()): ?>
                            <tr>
                                <td>#<?= (int) $user['id'] ?></td>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td>
                                    <span class="role-badge <?= htmlspecialchars($user['role']) ?>">
                                        <?= ucfirst(htmlspecialchars($user['role'])) ?>
                                    </span>
                                </td>
                                <td><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                                <td>
                                    <div class="user-actions">
                                        <a class="action-edit"
                                           href="index.php?page=user_edit&id=<?= (int) $user['id'] ?>">
                                            Edit
                                        </a>

                                        <?php if ((int) $user['id'] !== (int) ($_SESSION['user_id'] ?? 0)): ?>
                                            <form method="POST" action="index.php?page=user_delete"
                                                  onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                                                <button type="submit" class="action-delete">Delete</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="empty-state">No users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
