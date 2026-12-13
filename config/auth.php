
<?php

function requireLogin()
{
    if (empty($_SESSION['user_id'])) {
        header("Location: index.php?page=login");
        exit;
    }
}

function requireAdmin()
{
    requireLogin();

    if (($_SESSION['user_role'] ?? '') !== 'admin') {
        header("Location: index.php?page=dashboard");
        exit;
    }
}
