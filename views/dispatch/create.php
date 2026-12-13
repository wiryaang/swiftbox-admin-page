
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftBox | Assign Shipment</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dispatch.css">
</head>
<body>

<div class="sidebar">
    <h2>SwiftBox</h2>
    <p>LOGISTICS MANAGEMENT</p>

    <nav>
        <a href="index.php">Dashboard</a>
        <a href="index.php?page=shipments">Shipments</a>
        <a href="index.php?page=tracking">Tracking</a>
        <a class="active" href="index.php?page=dispatch">Dispatch</a>
        <a href="index.php?page=drivers">Drivers</a>
        <a href="#">Notifications</a>
    </nav>
</div>

<div class="main-content">

    <header>
        <div>
            <h1>Assign Shipment</h1>
            <p>Choose a shipment and an available driver.</p>
        </div>

        <div class="admin">Administrator</div>
    </header>

    <?php if (isset($_GET['error'])): ?>
        <div class="error-message">
            Unable to create assignment. Check your shipment and driver selections.
        </div>
    <?php endif; ?>

    <div class="dispatch-form-container">

        <div class="form-heading">
            <h2>Assignment Information</h2>
            <p>Select the shipment and driver for this delivery.</p>
        </div>

        <?php
        $hasShipments = $shipments && $shipments->num_rows > 0;
        $hasDrivers = $drivers && $drivers->num_rows > 0;
        ?>

        <?php if ($hasShipments && $hasDrivers): ?>

            <form method="POST" action="index.php?page=dispatch_store">
                <?= csrfField() ?>

                <div class="form-grid">

                    <div class="form-group full-width">
                        <label>Select Shipment *</label>

                        <select name="shipment_id" required>
                            <option value="">Choose a shipment</option>

                            <?php while ($shipment = $shipments->fetch_assoc()): ?>
                                <option value="<?= (int) $shipment['id'] ?>">
                                    <?= htmlspecialchars(
                                        $shipment['tracking_number'] . ' - ' .
                                        $shipment['recipient_name']
                                    ) ?>
                                </option>
                            <?php endwhile; ?>

                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label>Select Driver *</label>

                        <select name="driver_id" required>
                            <option value="">Choose an available driver</option>

                            <?php while ($driver = $drivers->fetch_assoc()): ?>
                                <option value="<?= (int) $driver['id'] ?>">
                                    <?= htmlspecialchars(
                                        $driver['name'] . ' - ' .
                                        ($driver['phone'] ?? 'No phone')
                                    ) ?>
                                </option>
                            <?php endwhile; ?>

                        </select>
                    </div>

                </div>

                <div class="assignment-note">
                    New assignments will automatically receive the status Assigned.
                </div>

                <div class="form-actions">
                    <a href="index.php?page=dispatch" class="cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="submit-btn">
                        Confirm Assignment
                    </button>
                </div>

            </form>

        <?php else: ?>

            <div class="empty-form-message">
                <?php if (!$hasShipments && !$hasDrivers): ?>
                    No eligible shipments or available drivers. Register a driver
                    and ensure a shipment is not already assigned.
                <?php elseif (!$hasShipments): ?>
                    No unassigned shipments are available.
                <?php else: ?>
                    No available drivers. Add a driver or change an inactive
                    driver's status to Available.
                <?php endif; ?>
            </div>

            <a href="index.php?page=dispatch" class="cancel-btn">
                Back to Dispatch
            </a>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
