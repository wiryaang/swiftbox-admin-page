
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftBox | Edit Dispatch</title>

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
            <h1>Edit Dispatch</h1>
            <p>Update shipment assignment and delivery status.</p>
        </div>

        <div class="admin">Administrator</div>
    </header>

    <div class="dispatch-form-container">

        <div class="form-heading">
            <h2>Assignment Information</h2>
            <p>Modify the assigned shipment, driver, or status.</p>
        </div>

        <?php
        $shipmentRows = [];

        if ($shipments) {
            while ($shipment = $shipments->fetch_assoc()) {
                $shipmentRows[] = $shipment;
            }
        }

        $driverRows = [];

        if ($drivers) {
            while ($driver = $drivers->fetch_assoc()) {
                $driverRows[] = $driver;
            }
        }
        ?>

        <form method="POST" action="index.php?page=dispatch_update">
            <?= csrfField() ?>

            <input type="hidden" name="id" value="<?= (int) $dispatch['id'] ?>">

            <div class="form-grid">

                <div class="form-group full-width">
                    <label>Select Shipment *</label>

                    <select name="shipment_id" required>
                        <?php foreach ($shipmentRows as $shipment): ?>
                            <option
                                value="<?= (int) $shipment['id'] ?>"
                                <?= (int) $dispatch['shipment_id'] === (int) $shipment['id'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars(
                                    $shipment['tracking_number'] . ' - ' .
                                    $shipment['recipient_name']
                                ) ?>
                            </option>
                        <?php endforeach; ?>

                        <?php if (!in_array((int) $dispatch['shipment_id'], array_column($shipmentRows, 'id'))): ?>
                            <option value="<?= (int) $dispatch['shipment_id'] ?>" selected>
                                Current shipment (already assigned)
                            </option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label>Select Driver *</label>

                    <select name="driver_id" required>
                        <?php foreach ($driverRows as $driver): ?>
                            <option
                                value="<?= (int) $driver['id'] ?>"
                                <?= (int) $dispatch['driver_id'] === (int) $driver['id'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($driver['name']) ?>
                            </option>
                        <?php endforeach; ?>

                        <?php if (!in_array((int) $dispatch['driver_id'], array_column($driverRows, 'id'))): ?>
                            <option value="<?= (int) $dispatch['driver_id'] ?>" selected>
                                Current driver (already assigned)
                            </option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label>Dispatch Status *</label>

                    <select name="status" required>
                        <option value="assigned" <?= $dispatch['status'] === 'assigned' ? 'selected' : '' ?>>
                            Assigned
                        </option>

                        <option value="in_progress" <?= $dispatch['status'] === 'in_progress' ? 'selected' : '' ?>>
                            In Progress
                        </option>

                        <option value="completed" <?= $dispatch['status'] === 'completed' ? 'selected' : '' ?>>
                            Completed
                        </option>
                    </select>
                </div>

            </div>

            <div class="form-actions">
                <a href="index.php?page=dispatch" class="cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="submit-btn">
                    Update Dispatch
                </button>
            </div>

        </form>

    </div>

</div>

</body>
</html>
