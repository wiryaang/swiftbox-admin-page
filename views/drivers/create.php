
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftBox | Add Driver</title>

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
            <h1>Add New Driver</h1>
            <p>Register a new delivery driver.</p>
        </div>

        <div class="admin">Administrator</div>
    </header>

    <?php if (isset($_GET['error'])): ?>
        <div class="error-message">
            Please enter a valid driver name and status.
        </div>
    <?php endif; ?>

    <div class="driver-form-container">

        <div class="form-heading">
            <h2>Driver Information</h2>
            <p>Enter the driver's contact information and availability.</p>
        </div>

        <form method="POST" action="index.php?page=driver_store">
            <?= csrfField() ?>


            <div class="form-grid">

                <div class="form-group">
                    <label>Driver Name *</label>
                    <input
                        type="text"
                        name="name"
                        placeholder="Enter driver's full name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input
                        type="tel"
                        name="phone"
                        placeholder="Enter phone number"
                    >
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Enter email address"
                    >
                </div>

                <div class="form-group">
                    <label>Driver Status *</label>
                    <select name="status" required>
                        <option value="available">Available</option>
                        <option value="busy">Busy</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

            </div>

            <div class="form-actions">
                <a href="index.php?page=drivers" class="cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="submit-btn">
                    Save Driver
                </button>
            </div>

        </form>

    </div>

</div>

</body>
</html>
