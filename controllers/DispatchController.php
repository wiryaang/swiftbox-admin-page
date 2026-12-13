
<?php

require_once 'models/Dispatch.php';

class DispatchController
{
    private $dispatch;

    public function __construct($db)
    {
        $this->dispatch = new Dispatch($db);
    }

    public function index()
    {
        $dispatches = $this->dispatch->getAllDispatches();
        require 'views/dispatch/index.php';
    }

    public function create()
    {
        $shipments = $this->dispatch->getAvailableShipments();
        $drivers = $this->dispatch->getAvailableDrivers();

        require 'views/dispatch/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=dispatch');
            exit;
        }

        $shipmentId = (int) ($_POST['shipment_id'] ?? 0);
        $driverId = (int) ($_POST['driver_id'] ?? 0);

        if (
            $shipmentId <= 0 ||
            $driverId <= 0 ||
            !$this->dispatch->createDispatch($shipmentId, $driverId)
        ) {
            header('Location: index.php?page=dispatch_create&error=1');
            exit;
        }

        header('Location: index.php?page=dispatch&success=created');
        exit;
    }

    public function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $dispatch = $this->dispatch->getDispatchById($id);

        if (!$dispatch) {
            header('Location: index.php?page=dispatch');
            exit;
        }

        $shipments = $this->dispatch->getAvailableShipments();
        $drivers = $this->dispatch->getAvailableDrivers();

        require 'views/dispatch/edit.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=dispatch');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $shipmentId = (int) ($_POST['shipment_id'] ?? 0);
        $driverId = (int) ($_POST['driver_id'] ?? 0);
        $status = $_POST['status'] ?? '';

        $allowed = ['assigned', 'in_progress', 'completed'];

        if (
            $id <= 0 ||
            $shipmentId <= 0 ||
            $driverId <= 0 ||
            !in_array($status, $allowed, true) ||
            !$this->dispatch->updateDispatch(
                $id,
                $shipmentId,
                $driverId,
                $status
            )
        ) {
            header('Location: index.php?page=dispatch&error=1');
            exit;
        }

        header('Location: index.php?page=dispatch&success=updated');
        exit;
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=dispatch');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0 && $this->dispatch->deleteDispatch($id)) {
            header('Location: index.php?page=dispatch&success=deleted');
            exit;
        }

        header('Location: index.php?page=dispatch&error=1');
        exit;
    }

    public function updateStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=dispatch');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';

        $allowed = ['assigned', 'in_progress', 'completed'];

        if (
            $id > 0 &&
            in_array($status, $allowed, true) &&
            $this->dispatch->updateDispatchStatus($id, $status)
        ) {
            header('Location: index.php?page=dispatch&success=updated');
            exit;
        }

        header('Location: index.php?page=dispatch&error=1');
        exit;
    }
}
