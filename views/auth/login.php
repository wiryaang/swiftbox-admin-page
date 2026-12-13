
<?php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftBox | Login</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<div class="login-container">

    <div class="login-left">
        <div class="login-brand">
            <h1>SwiftBox</h1>
            <span>LOGISTICS MANAGEMENT</span>
        </div>

        <div class="login-message">
            <h2>Manage your deliveries with confidence.</h2>
            <p>
                Monitor shipments, coordinate drivers, manage dispatches,
                and keep your logistics operations connected.
            </p>
        </div>

        <div class="login-footer">
            SwiftBox Logistics Management System
        </div>
    </div>

    <div class="login-right">
        <div class="login-form-container">

            <div class="mobile-brand">
                <h1>SwiftBox</h1>
                <span>LOGISTICS MANAGEMENT</span>
            </div>

            <h2>Welcome Back</h2>
            <p class="login-subtitle">Sign in to access your dashboard.</p>

            <?php if (!empty($error)): ?>
                <div class="login-error">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php?page=login">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                >

                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    autocomplete="username"
                    required
                >

                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

                <button type="submit">Sign In</button>

            </form>

            <p class="login-security">
                Authorized SwiftBox personnel only.
            </p>

        </div>
    </div>

</div>

</body>
</html>
