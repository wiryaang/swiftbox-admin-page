
<?php
$totalShipments = $conn->query(
    "SELECT COUNT(*) AS total FROM shipments"
)->fetch_assoc()['total'];

$totalDrivers = $conn->query(
    "SELECT COUNT(*) AS total FROM drivers"
)->fetch_assoc()['total'];

$pendingShipments = $conn->query(
    "SELECT COUNT(*) AS total FROM shipments WHERE status = 'pending'"
)->fetch_assoc()['total'];

$deliveredShipments = $conn->query(
    "SELECT COUNT(*) AS total FROM shipments WHERE status = 'delivered'"
)->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftBox | Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php require 'views/layouts/sidebar.php'; ?>

<div class="main-content">
    <header>
        <div>
            <h1>Dashboard</h1>
            <p>Welcome to SwiftBox Logistics Management</p>
        </div>

        <div class="admin">
            <?= htmlspecialchars($_SESSION['user_name'] ?? 'Administrator', ENT_QUOTES, 'UTF-8') ?>
            (<?= htmlspecialchars($_SESSION['user_role'] ?? 'admin', ENT_QUOTES, 'UTF-8') ?>)
        </div>
    </header>

    <section class="stats">
        <div class="stat-card">
            <p>Total Shipments</p>
            <h2><?= $totalShipments ?></h2>
        </div>

        <div class="stat-card">
            <p>Total Drivers</p>
            <h2><?= $totalDrivers ?></h2>
        </div>

        <div class="stat-card">
            <p>Pending Shipments</p>
            <h2><?= $pendingShipments ?></h2>
        </div>

        <div class="stat-card">
            <p>Delivered Shipments</p>
            <h2><?= $deliveredShipments ?></h2>
        </div>
    </section>

    <section class="welcome-card">
        <h2>Welcome to SwiftBox</h2>
        <p>
            Manage shipments, monitor deliveries, assign drivers,
            and track logistics operations from one place.
        </p>
    </section>
</div>

</body>
</html>
