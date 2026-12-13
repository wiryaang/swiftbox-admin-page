
<?php
$total = $shipments->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftBox | Shipments</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/shipments.css">
</head>
<body>

<?php require 'views/layouts/sidebar.php'; ?>

<div class="main-content">

    <header>
        <div>
            <h1>Shipment Management</h1>
            <p>Manage and monitor all parcel shipments.</p>
        </div>

        <div class="admin">
            <?= htmlspecialchars($_SESSION['user_name'] ?? 'Administrator') ?>
        </div>
    </header>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-message">
            <?php
            if ($_GET['success'] === 'updated') {
                echo "Shipment updated successfully!";
            } elseif ($_GET['success'] === 'deleted') {
                echo "Shipment deleted successfully!";
            } else {
                echo "Shipment created successfully!";
            }
            ?>
        </div>
    <?php endif; ?>

    <div class="shipment-toolbar">

        <form method="GET" action="index.php" class="search-form">
            <input type="hidden" name="page" value="shipments">

            <input
                type="text"
                name="search"
                placeholder="Search tracking number..."
                value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
            >

            <button type="submit" class="search-btn">
                Search
            </button>
        </form>

        <a href="index.php?page=shipment_create" class="add-btn">
            + Add Shipment
        </a>

    </div>

    <div class="shipment-summary">
        <div class="summary-card">
            <p>Total Shipments</p>
            <h2><?= $total ?></h2>
        </div>
    </div>

    <div class="table-container">

        <div class="table-heading">
            <h2>All Shipments</h2>
            <span><?= $total ?> records</span>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Tracking Number</th>
                    <th>Sender</th>
                    <th>Recipient</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Date Created</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($total > 0): ?>

                    <?php while ($row = $shipments->fetch_assoc()): ?>

                        <tr>
                            <td class="tracking-number">
                                <?= htmlspecialchars($row['tracking_number']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['sender_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['recipient_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['recipient_phone']) ?>
                            </td>

                            <td>
                                <span class="status <?= htmlspecialchars($row['status']) ?>">
                                    <?= ucwords(str_replace('_', ' ', $row['status'])) ?>
                                </span>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['created_at']) ?>
                            </td>

                            <td class="action-buttons">

                                <a
                                    class="action-edit"
                                    href="index.php?page=shipment_edit&id=<?= (int)$row['id'] ?>"
                                >
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="index.php?page=shipment_delete"
                                    onsubmit="return confirm('Are you sure you want to delete this shipment?');"
                                >
                                <?= csrfField() ?>
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$row['id'] ?>"
                                    >

                                    <button type="submit" class="action-delete">
                                        Delete
                                    </button>
                                </form>

                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="empty-state">
                            No shipments found. Add your first shipment!
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
