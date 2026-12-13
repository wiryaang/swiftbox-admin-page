
<?php

// Start the session before sending any output.
$isSecure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => $isSecure,
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

// Load configuration files.
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/csrf.php';

// Load controllers.
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ShipmentController.php';
require_once __DIR__ . '/controllers/TrackingController.php';
require_once __DIR__ . '/controllers/DriverController.php';
require_once __DIR__ . '/controllers/DispatchController.php';
require_once __DIR__ . '/controllers/NotificationController.php';
require_once __DIR__ . '/controllers/UserController.php';

$page = $_GET['page'] ?? 'dashboard';

// Login and logout are accessible without an existing session.
if ($page !== 'login' && $page !== 'logout') {
    requireLogin();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $page !== 'login') {
        verifyCsrfToken();
    }
}

// Only admins can access User Management.
$adminPages = [
    'users',
    'user_create',
    'user_store',
    'user_edit',
    'user_update',
    'user_delete'
];

if (in_array($page, $adminPages, true)) {
    requireAdmin();
}

$authController = new AuthController($conn);

switch ($page) {

    // AUTHENTICATION
    case 'login':
        $authController->login();
        break;

    case 'logout':
        $authController->logout();
        break;

    // DASHBOARD
    case 'dashboard':
        require __DIR__ . '/views/dashboard/index.php';
        break;

    // SHIPMENTS
    case 'shipments':
        $controller = new ShipmentController($conn);
        $controller->index();
        break;

    case 'shipment_create':
        $controller = new ShipmentController($conn);
        $controller->create();
        break;

    case 'shipment_store':
        $controller = new ShipmentController($conn);
        $controller->store();
        break;

    case 'shipment_edit':
        $controller = new ShipmentController($conn);
        $controller->edit();
        break;

    case 'shipment_update':
        $controller = new ShipmentController($conn);
        $controller->update();
        break;

    case 'shipment_delete':
        $controller = new ShipmentController($conn);
        $controller->destroy();
        break;

    // TRACKING
    case 'tracking':
        $controller = new TrackingController($conn);
        $controller->index();
        break;

    case 'tracking_create':
        $controller = new TrackingController($conn);
        $controller->create();
        break;

    case 'tracking_store':
        $controller = new TrackingController($conn);
        $controller->store();
        break;

    // DRIVERS
    case 'drivers':
        $controller = new DriverController($conn);
        $controller->index();
        break;

    case 'driver_create':
        $controller = new DriverController($conn);
        $controller->create();
        break;

    case 'driver_store':
        $controller = new DriverController($conn);
        $controller->store();
        break;

    case 'driver_edit':
        $controller = new DriverController($conn);
        $controller->edit();
        break;

    case 'driver_update':
        $controller = new DriverController($conn);
        $controller->update();
        break;

    case 'driver_delete':
        $controller = new DriverController($conn);
        $controller->delete();
        break;

    // DISPATCH
    case 'dispatch':
        $controller = new DispatchController($conn);
        $controller->index();
        break;

    case 'dispatch_create':
        $controller = new DispatchController($conn);
        $controller->create();
        break;

    case 'dispatch_store':
        $controller = new DispatchController($conn);
        $controller->store();
        break;

    case 'dispatch_edit':
        $controller = new DispatchController($conn);
        $controller->edit();
        break;

    case 'dispatch_update':
        $controller = new DispatchController($conn);
        $controller->update();
        break;

    case 'dispatch_delete':
        $controller = new DispatchController($conn);
        $controller->delete();
        break;

    // NOTIFICATIONS
    case 'notifications':
        $controller = new NotificationController($conn);
        $controller->index();
        break;

    case 'notifications_mark_read':
        $controller = new NotificationController($conn);
        $controller->markRead();
        break;

    case 'notifications_mark_all':
        $controller = new NotificationController($conn);
        $controller->markAllRead();
        break;

    case 'notifications_delete':
        $controller = new NotificationController($conn);
        $controller->delete();
        break;

    // USER MANAGEMENT
    case 'users':
        $controller = new UserController($conn);
        $controller->index();
        break;

    case 'user_create':
        $controller = new UserController($conn);
        $controller->create();
        break;

    case 'user_store':
        $controller = new UserController($conn);
        $controller->store();
        break;

    case 'user_edit':
        $controller = new UserController($conn);
        $controller->edit();
        break;

    case 'user_update':
        $controller = new UserController($conn);
        $controller->update();
        break;

    case 'user_delete':
        $controller = new UserController($conn);
        $controller->delete();
        break;

    default:
        require __DIR__ . '/views/dashboard/index.php';
        break;
}
