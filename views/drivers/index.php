
<?php
$totalDrivers = 0;
$availableDrivers = 0;
$busyDrivers = 0;
$inactiveDrivers = 0;

$driverRows = [];

if ($drivers) {
    while ($row = $drivers->fetch_assoc()) {
        $driverRows[] = $row;
        $totalDrivers++;

        if ($row['status'] === 'available') {
            $availableDrivers++;
        } elseif ($row['status'] === 'busy') {
            $busyDrivers++;
        } elseif ($row['status'] === 'inactive') {
            $inactiveDrivers++;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftBox | Drivers</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/drivers.css">
</head>
<body>

<?php require 'views/layouts/sidebar.php'; ?>

<div class="main-content">

    <header>
        <div>
            <h1>Driver Management</h1>
            <p>Manage driver information and monitor availability.</p>
        </div>

        <div class="admin">
            <?= htmlspecialchars($_SESSION['user_name'] ?? 'Administrator') ?>
        </div>
    </header>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-message">
            <?php
            $messages = [
                'created' => 'Driver added successfully!',
                'updated' => 'Driver information updated successfully!',
                'deleted' => 'Driver deleted successfully!'
            ];

            echo htmlspecialchars(
                $messages[$_GET['success']] ?? 'Operation completed.'
            );
            ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="error-message">
            Unable to complete the operation. Please check the information.
        </div>
    <?php endif; ?>

    <div class="driver-toolbar">
        <div>
            <h2>Driver Records</h2>
            <p>View and manage registered delivery drivers.</p>
        </div>

        <a href="index.php?page=driver_create" class="add-btn">
            + Add Driver
        </a>
    </div>

    <div class="driver-stats">

        <div class="driver-stat-card">
            <span>Total Drivers</span>
            <h2><?= $totalDrivers ?></h2>
        </div>

        <div class="driver-stat-card">
            <span>Available</span>
            <h2 class="stat-available"><?= $availableDrivers ?></h2>
        </div>

        <div class="driver-stat-card">
            <span>Busy</span>
            <h2 class="stat-busy"><?= $busyDrivers ?></h2>
        </div>

        <div class="driver-stat-card">
            <span>Inactive</span>
            <h2 class="stat-inactive"><?= $inactiveDrivers ?></h2>
        </div>

    </div>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>Driver ID</th>
                    <th>Driver Name</th>
                    <th>Phone Number</th>
                    <th>Email Address</th>
                    <th>Status</th>
                    <th>Date Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($driverRows) > 0): ?>

                    <?php foreach ($driverRows as $row): ?>

                        <tr>
                            <td class="driver-id">
                                DRV-<?= str_pad($row['id'], 3, '0', STR_PAD_LEFT) ?>
                            </td>

                            <td class="driver-name">
                                <?= htmlspecialchars($row['name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['phone'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['email'] ?? '-') ?>
                            </td>

                            <td>
                                <span class="driver-status <?= htmlspecialchars($row['status']) ?>">
                                    <?= htmlspecialchars(ucwords($row['status'])) ?>
                                </span>
                            </td>

                            <td class="driver-date">
                                <?= htmlspecialchars($row['created_at']) ?>
                            </td>

                            <td>
                                <div class="driver-actions">

                                    <a
                                        href="index.php?page=driver_edit&id=<?= (int) $row['id'] ?>"
                                        class="action-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="index.php?page=driver_delete"
                                        onsubmit="return confirm('Are you sure you want to delete this driver?');"
                                    >
                                    <?= csrfField() ?>
                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $row['id'] ?>"
                                        >

                                        <button type="submit" class="action-delete">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="empty-state">
                            No drivers have been registered yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
