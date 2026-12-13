
<?php

require_once 'models/Shipment.php';

class ShipmentController
{
    private $shipment;

    public function __construct($db)
    {
        $this->shipment = new Shipment($db);
    }

    public function index()
    {
        $search = trim($_GET['search'] ?? '');
        $shipments = $this->shipment->getAll($search);

        require 'views/shipments/index.php';
    }

    public function create()
    {
        require 'views/shipments/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=shipments');
            exit;
        }

        $data = [
            'tracking_number' => trim($_POST['tracking_number'] ?? ''),
            'sender_name' => trim($_POST['sender_name'] ?? ''),
            'recipient_name' => trim($_POST['recipient_name'] ?? ''),
            'recipient_address' => trim($_POST['recipient_address'] ?? ''),
            'recipient_phone' => trim($_POST['recipient_phone'] ?? ''),
            'description' => trim($_POST['description'] ?? '')
        ];

        foreach ($data as $value) {
            if ($value === '') {
                die("Please complete all shipment fields.");
            }
        }

        if ($this->shipment->create($data)) {
            header('Location: index.php?page=shipments&success=created');
            exit;
        }

        die("Unable to create shipment. Please try again.");
    }

public function edit()
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id) {
        die("Invalid shipment ID.");
    }

    $shipment = $this->shipment->getById($id);

    if (!$shipment) {
        die("Shipment not found.");
    }

    require 'views/shipments/edit.php';
}

public function update()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?page=shipments');
        exit;
    }

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id) {
        die("Invalid shipment ID.");
    }

    $data = [
        'sender_name' => trim($_POST['sender_name'] ?? ''),
        'recipient_name' => trim($_POST['recipient_name'] ?? ''),
        'recipient_address' => trim($_POST['recipient_address'] ?? ''),
        'recipient_phone' => trim($_POST['recipient_phone'] ?? ''),
        'description' => trim($_POST['description'] ?? '')
    ];

    foreach ($data as $value) {
        if ($value === '') {
            die("Please complete all shipment fields.");
        }
    }

    if ($this->shipment->update($id, $data)) {
        header('Location: index.php?page=shipments&success=updated');
        exit;
    }

    die("Unable to update shipment.");
}

public function destroy()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?page=shipments');
        exit;
    }

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id) {
        die("Invalid shipment ID.");
    }

    if ($this->shipment->delete($id)) {
        header('Location: index.php?page=shipments&success=deleted');
        exit;
    }

    die("Unable to delete shipment.");
}

}
