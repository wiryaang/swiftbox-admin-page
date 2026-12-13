
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftBox | Add Shipment</title>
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
            <h1>Add New Shipment</h1>
            <p>Enter the shipment and recipient information.</p>
        </div>

        <div class="admin">Administrator</div>
    </header>

    <div class="form-container">

        <div class="form-heading">
            <h2>Shipment Information</h2>
            <p>Fields marked with * are required.</p>
        </div>

        <form action="index.php?page=shipment_store" method="POST">
            <?= csrfField() ?>

            <div class="form-grid">

                <div class="form-group">
                    <label>Tracking Number *</label>
                    <input type="text" name="tracking_number" placeholder="e.g. SBX-2026-001" required>
                </div>

                <div class="form-group">
                    <label>Sender Name *</label>
                    <input type="text" name="sender_name" placeholder="Enter sender name" required>
                </div>

                <div class="form-group">
                    <label>Recipient Name *</label>
                    <input type="text" name="recipient_name" placeholder="Enter recipient name" required>
                </div>

                <div class="form-group">
                    <label>Recipient Phone *</label>
                    <input type="text" name="recipient_phone" placeholder="Enter phone number" required>
                </div>

                <div class="form-group full-width">
                    <label>Recipient Address *</label>
                    <textarea name="recipient_address" rows="3" placeholder="Enter complete delivery address" required></textarea>
                </div>

                <div class="form-group full-width">
                    <label>Parcel Description *</label>
                    <textarea name="description" rows="3" placeholder="Describe the parcel" required></textarea>
                </div>

            </div>

            <div class="form-actions">
                <a href="index.php?page=shipments" class="cancel-btn">Cancel</a>
                <button type="submit" class="add-btn">Save Shipment</button>
            </div>

        </form>

    </div>

</div>

</body>
</html>
