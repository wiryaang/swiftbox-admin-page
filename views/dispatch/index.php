
<?php
$total = 0;
$assigned = 0;
$inProgress = 0;
$completed = 0;

$rows = [];

if ($dispatches) {
    while ($row = $dispatches->fetch_assoc()) {
        $rows[] = $row;
        $total++;

        if ($row['status'] === 'assigned') {
            $assigned++;
        } elseif ($row['status'] === 'in_progress') {
            $inProgress++;
        } elseif ($row['status'] === 'completed') {
            $completed++;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftBox | Dispatch</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dispatch.css">
</head>
<body>

<?php require 'views/layouts/sidebar.php'; ?>

<div class="main-content">

    <header>
        <div>
            <h1>Dispatch Management</h1>
            <p>Assign shipments to drivers and monitor delivery operations.</p>
        </div>

        <div class="admin">
            <?= htmlspecialchars($_SESSION['user_name'] ?? 'Administrator') ?>
        </div>
    </header>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-message">
            Dispatch operation completed successfully.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="error-message">
            Unable to complete the dispatch operation.
        </div>
    <?php endif; ?>

    <div class="dispatch-toolbar">
        <div>
            <h2>Dispatch Records</h2>
            <p>Manage shipment and driver assignments.</p>
        </div>

        <a href="index.php?page=dispatch_create" class="add-btn">
            + Assign Shipment
        </a>
    </div>

    <div class="dispatch-stats">

        <div class="dispatch-stat-card">
            <span>Total Dispatches</span>
            <h2><?= $total ?></h2>
        </div>

        <div class="dispatch-stat-card">
            <span>Assigned</span>
            <h2 class="stat-assigned"><?= $assigned ?></h2>
        </div>

        <div class="dispatch-stat-card">
            <span>In Progress</span>
            <h2 class="stat-progress"><?= $inProgress ?></h2>
        </div>

        <div class="dispatch-stat-card">
            <span>Completed</span>
            <h2 class="stat-completed"><?= $completed ?></h2>
        </div>

    </div>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>Dispatch ID</th>
                    <th>Tracking Number</th>
                    <th>Recipient</th>
                    <th>Driver</th>
                    <th>Driver Phone</th>
                    <th>Dispatch Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($rows) > 0): ?>

                    <?php foreach ($rows as $row): ?>

                        <tr>
                            <td class="dispatch-id">
                                DSP-<?= str_pad($row['id'], 3, '0', STR_PAD_LEFT) ?>
                            </td>

                            <td class="tracking-number">
                                <?= htmlspecialchars($row['tracking_number']) ?>
                            </td>

                            <td class="recipient-name">
                                <?= htmlspecialchars($row['recipient_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['driver_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['driver_phone'] ?? '-') ?>
                            </td>

                            <td class="dispatch-date">
                                <?= htmlspecialchars($row['dispatch_date']) ?>
                            </td>

                            <td>
                                <span class="dispatch-status <?= htmlspecialchars($row['status']) ?>">
                                    <?= htmlspecialchars(ucwords(str_replace('_', ' ', $row['status']))) ?>
                                </span>
                            </td>

                            <td>
                                <div class="dispatch-actions">

                                    <a
                                        href="index.php?page=dispatch_edit&id=<?= (int) $row['id'] ?>"
                                        class="action-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="index.php?page=dispatch_delete"
                                        onsubmit="return confirm('Delete this dispatch assignment?');"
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
                        <td colspan="8" class="empty-state">
                            No dispatch records available yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
