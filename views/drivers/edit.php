
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftBox | Edit Driver</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/drivers.css">
</head>
<body>

<div class="sidebar">
    <h2>SwiftBox</h2>
    <p>LOGISTICS MANAGEMENT</p>

    <nav>
        <a href="index.php">Dashboard</a>
        <a href="index.php?page=shipments">Shipments</a>
        <a href="index.php?page=tracking">Tracking</a>
        <a href="#">Dispatch</a>
        <a class="active" href="index.php?page=drivers">Drivers</a>
        <a href="#">Notifications</a>
    </nav>
</div>

<div class="main-content">

    <header>
        <div>
            <h1>Edit Driver</h1>
            <p>Update registered driver information.</p>
        </div>

        <div class="admin">Administrator</div>
    </header>

    <div class="driver-form-container">

        <div class="form-heading">
            <h2>Driver Information</h2>
            <p>Update the driver's contact information and availability.</p>
        </div>

        <form method="POST" action="index.php?page=driver_update">
            <?= csrfField() ?>

            <input
                type="hidden"
                name="id"
                value="<?= (int) $driver['id'] ?>"
            >

            <div class="form-grid">

                <div class="form-group">
                    <label>Driver Name *</label>
                    <input
                        type="text"
                        name="name"
                        value="<?= htmlspecialchars($driver['name']) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input
                        type="tel"
                        name="phone"
                        value="<?= htmlspecialchars($driver['phone'] ?? '') ?>"
                    >
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars($driver['email'] ?? '') ?>"
                    >
                </div>

                <div class="form-group">
                    <label>Driver Status *</label>
                    <select name="status" required>
                        <option value="available" <?= $driver['status'] === 'available' ? 'selected' : '' ?>>
                            Available
                        </option>

                        <option value="busy" <?= $driver['status'] === 'busy' ? 'selected' : '' ?>>
                            Busy
                        </option>

                        <option value="inactive" <?= $driver['status'] === 'inactive' ? 'selected' : '' ?>>
                            Inactive
                        </option>
                    </select>
                </div>

            </div>

            <div class="form-actions">
                <a href="index.php?page=drivers" class="cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="submit-btn">
                    Update Driver
                </button>
            </div>

        </form>

    </div>

</div>

</body>
</html>
