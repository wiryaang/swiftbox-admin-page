
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftBox | Tracking</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/tracking.css">
</head>
<body>

<?php require 'views/layouts/sidebar.php'; ?>

<div class="main-content">

    <header>
        <div>
            <h1>Scanning & Tracking</h1>
            <p>Monitor shipment progress and record parcel updates.</p>
        </div>

        <div class="admin">Administrator</div>
    </header>

    <?php if (isset($_GET['success'])): ?>
        <div class="success-message">
            <span>✓</span>
            Tracking update saved successfully!
        </div>
    <?php endif; ?>

    <div class="tracking-toolbar">
        <div>
            <h2>Shipment Tracking Records</h2>
            <p>View all shipments and their current status.</p>
        </div>

        <a href="index.php?page=tracking_create" class="add-btn">
            + Record Scan
        </a>
    </div>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>Tracking Number</th>
                    <th>Recipient</th>
                    <th>Address</th>
                    <th>Current Status</th>
                    <th>Date Created</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($shipments && $shipments->num_rows > 0): ?>

                    <?php while ($row = $shipments->fetch_assoc()): ?>

                        <tr>
                            <td class="tracking-number">
                                <?= htmlspecialchars($row['tracking_number']) ?>
                            </td>

                            <td class="recipient-name">
                                <?= htmlspecialchars($row['recipient_name']) ?>
                            </td>

                            <td class="recipient-address">
                                <?= htmlspecialchars($row['recipient_address']) ?>
                            </td>

                            <td>
                                <span class="status <?= htmlspecialchars($row['status']) ?>">
                                    <?= htmlspecialchars(ucwords(str_replace('_', ' ', $row['status']))) ?>
                                </span>
                            </td>

                            <td class="date-created">
                                <?= htmlspecialchars($row['created_at']) ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="empty-state">
                            No shipments available for tracking.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
