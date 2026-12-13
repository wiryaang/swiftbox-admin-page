
<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftBox | Edit Shipment</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/shipments.css">
</head>
<body>

<div class="sidebar">
    <h2>SwiftBox</h2>
    <p>LOGISTICS MANAGEMENT</p>

    <nav>
        <a href="index.php">Dashboard</a>
        <a class="active" href="index.php?page=shipments">Shipments</a>
        <a href="#">Tracking</a>
        <a href="#">Dispatch</a>
        <a href="#">Drivers</a>
        <a href="#">Notifications</a>
    </nav>
</div>

<div class="main-content">

    <header>
        <div>
            <h1>Edit Shipment</h1>
            <p>Update shipment information.</p>
        </div>
        <div class="admin">Administrator</div>
    </header>

    <div class="form-container">
        <div class="form-heading">
            <h2>Shipment Information</h2>
            <p>Tracking Number: <?= htmlspecialchars($shipment['tracking_number']) ?></p>
        </div>

        <form action="index.php?page=shipment_update" method="POST">
            <?= csrfField() ?>

            <input type="hidden" name="id"
                value="<?= (int)$shipment['id'] ?>">

            <div class="form-grid">

                <div class="form-group">
                    <label>Sender Name</label>
                    <input type="text" name="sender_name"
                        value="<?= htmlspecialchars($shipment['sender_name']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Recipient Name</label>
                    <input type="text" name="recipient_name"
                        value="<?= htmlspecialchars($shipment['recipient_name']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Recipient Phone</label>
                    <input type="text" name="recipient_phone"
                        value="<?= htmlspecialchars($shipment['recipient_phone']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Tracking Number</label>
                    <input type="text"
                        value="<?= htmlspecialchars($shipment['tracking_number']) ?>"
                        disabled>
                </div>

                <div class="form-group full-width">
                    <label>Recipient Address</label>
                    <textarea name="recipient_address" rows="3" required><?= htmlspecialchars($shipment['recipient_address']) ?></textarea>
                </div>

                <div class="form-group full-width">
                    <label>Parcel Description</label>
                    <textarea name="description" rows="3" required><?= htmlspecialchars($shipment['description']) ?></textarea>
                </div>

            </div>

            <div class="form-actions">
                <a href="index.php?page=shipments" class="cancel-btn">Cancel</a>
                <button type="submit" class="add-btn">Save Changes</button>
            </div>

        </form>
    </div>
</div>

</body>
</html>
