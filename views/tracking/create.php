
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftBox | Record Scan</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/tracking.css">
</head>
<body>

<div class="sidebar">
    <h2>SwiftBox</h2>
    <p>LOGISTICS MANAGEMENT</p>

    <nav>
        <a href="index.php">Dashboard</a>
        <a href="index.php?page=shipments">Shipments</a>
        <a class="active" href="index.php?page=tracking">Tracking</a>
        <a href="#">Dispatch</a>
        <a href="#">Drivers</a>
        <a href="#">Notifications</a>
    </nav>
</div>

<div class="main-content">

    <header>
        <div>
            <h1>Record Shipment Scan</h1>
            <p>Update the location and delivery status of a parcel.</p>
        </div>

        <div class="admin">Administrator</div>
    </header>

    <div class="form-container">

        <div class="form-heading">
            <h2>Tracking Information</h2>
            <p>Enter the latest shipment update.</p>
        </div>

        <?php if ($shipments && $shipments->num_rows > 0): ?>

            <form action="index.php?page=tracking_store" method="POST">
                <?= csrfField() ?>

                <div class="form-grid">

                    <div class="form-group full-width">
                        <label>Select Shipment *</label>

                        <select name="shipment_id" required>
                            <option value="">Choose tracking number</option>

                            <?php while ($row = $shipments->fetch_assoc()): ?>

                                <option value="<?= (int)$row['id'] ?>">
                                    <?= htmlspecialchars($row['tracking_number']) ?>
                                    - <?= htmlspecialchars($row['recipient_name']) ?>
                                </option>

                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Shipment Status *</label>

                        <select name="status" required>
                            <option value="">Select status</option>
                            <option value="pending">Pending</option>
                            <option value="picked_up">Picked Up</option>
                            <option value="in_transit">In Transit</option>
                            <option value="out_for_delivery">Out for Delivery</option>
                            <option value="delivered">Delivered</option>
                            <option value="failed">Failed</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Current Location *</label>

                        <input
                            type="text"
                            name="location"
                            placeholder="e.g. Jakarta Distribution Center"
                            required
                        >
                    </div>

                    <div class="form-group full-width">
                        <label>Update Description *</label>

                        <textarea
                            name="description"
                            rows="4"
                            placeholder="Describe the shipment update..."
                            required
                        ></textarea>
                    </div>

                </div>

                <div class="form-actions">
                    <a href="index.php?page=tracking" class="cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="add-btn">
                        Save Tracking Update
                    </button>
                </div>

            </form>

        <?php else: ?>

            <p>No shipments available. Please create a shipment first.</p>

            <a href="index.php?page=shipment_create" class="add-btn">
                Create Shipment
            </a>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
