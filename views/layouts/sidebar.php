
<?php

$currentPage = $_GET['page'] ?? 'dashboard';
$activePage = $currentPage;

if (str_starts_with($currentPage, 'shipment_')) {
    $activePage = 'shipments';
} elseif (str_starts_with($currentPage, 'tracking_')) {
    $activePage = 'tracking';
} elseif (str_starts_with($currentPage, 'dispatch_')) {
    $activePage = 'dispatch';
} elseif (str_starts_with($currentPage, 'driver_')) {
    $activePage = 'drivers';
} elseif (str_starts_with($currentPage, 'notifications_')) {
    $activePage = 'notifications';
} elseif (str_starts_with($currentPage, 'user_')) {
    $activePage = 'users';
}

?>

<div class="sidebar">
    <h2>SwiftBox</h2>
    <p>LOGISTICS MANAGEMENT</p>

    <nav>
        <a class="<?= $activePage === 'dashboard' ? 'active' : '' ?>"
           href="index.php">Dashboard</a>

        <a class="<?= $activePage === 'shipments' ? 'active' : '' ?>"
           href="index.php?page=shipments">Shipments</a>

        <a class="<?= $activePage === 'tracking' ? 'active' : '' ?>"
           href="index.php?page=tracking">Tracking</a>

        <a class="<?= $activePage === 'dispatch' ? 'active' : '' ?>"
           href="index.php?page=dispatch">Dispatch</a>

        <a class="<?= $activePage === 'drivers' ? 'active' : '' ?>"
           href="index.php?page=drivers">Drivers</a>

        <a class="<?= $activePage === 'notifications' ? 'active' : '' ?>"
           href="index.php?page=notifications">Notifications</a>

        <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
            <a class="<?= $activePage === 'users' ? 'active' : '' ?>"
               href="index.php?page=users">User Management</a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-logout">
        <a href="index.php?page=logout" style="
            display: block;
            color: #cbd5e1 !important;
            text-decoration: none !important;
            padding: 14px !important;
            border-radius: 6px !important;
            margin-bottom: 0 !important;
            font-size: 16px !important;
            font-family: Arial, sans-serif !important;
            background: transparent !important;
        ">Logout</a>
    </div>
</div>
