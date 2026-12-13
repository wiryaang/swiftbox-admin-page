
<?php

require_once 'models/Driver.php';

class DriverController
{
    private $driver;

    public function __construct($db)
    {
        $this->driver = new Driver($db);
    }

    public function index()
    {
        $drivers = $this->driver->getAllDrivers();
        require 'views/drivers/index.php';
    }

    public function create()
    {
        require 'views/drivers/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=drivers');
            exit;
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'status' => $_POST['status'] ?? 'available'
        ];

        $allowedStatuses = ['available', 'busy', 'inactive'];

        if (
            $data['name'] === '' ||
            !in_array($data['status'], $allowedStatuses, true)
        ) {
            header('Location: index.php?page=driver_create&error=1');
            exit;
        }

        if ($this->driver->createDriver($data)) {
            header('Location: index.php?page=drivers&success=created');
            exit;
        }

        header('Location: index.php?page=driver_create&error=1');
        exit;
    }

    public function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $driver = $this->driver->getDriverById($id);

        if (!$driver) {
            header('Location: index.php?page=drivers');
            exit;
        }

        require 'views/drivers/edit.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=drivers');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'status' => $_POST['status'] ?? 'available'
        ];

        $allowedStatuses = ['available', 'busy', 'inactive'];

        if (
            $id <= 0 ||
            $data['name'] === '' ||
            !in_array($data['status'], $allowedStatuses, true)
        ) {
            header('Location: index.php?page=drivers');
            exit;
        }

        if ($this->driver->updateDriver($id, $data)) {
            header('Location: index.php?page=drivers&success=updated');
            exit;
        }

        header('Location: index.php?page=drivers&error=1');
        exit;
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=drivers');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0 && $this->driver->deleteDriver($id)) {
            header('Location: index.php?page=drivers&success=deleted');
            exit;
        }

        header('Location: index.php?page=drivers&error=1');
        exit;
    }
}
