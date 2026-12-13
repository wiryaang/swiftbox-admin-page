
<?php

require_once 'models/Tracking.php';

class TrackingController
{
    private $tracking;

    public function __construct($db)
    {
        $this->tracking = new Tracking($db);
    }

    public function index()
    {
        $shipments = $this->tracking->getAllShipments();

        require 'views/tracking/index.php';
    }

    public function create()
    {
        $shipments = $this->tracking->getAllShipments();

        require 'views/tracking/create.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=tracking');
            exit;
        }

        $data = [
            'shipment_id' => filter_input(
                INPUT_POST,
                'shipment_id',
                FILTER_VALIDATE_INT
            ),
            'status' => $_POST['status'] ?? '',
            'location' => trim($_POST['location'] ?? ''),
            'description' => trim($_POST['description'] ?? '')
        ];

        $allowedStatuses = [
            'pending',
            'picked_up',
            'in_transit',
            'out_for_delivery',
            'delivered',
            'failed'
        ];

        if (
            !$data['shipment_id'] ||
            !in_array($data['status'], $allowedStatuses, true) ||
            $data['location'] === '' ||
            $data['description'] === ''
        ) {
            die("Please complete all tracking fields correctly.");
        }

        if ($this->tracking->addUpdate($data)) {
            header('Location: index.php?page=tracking&success=updated');
            exit;
        }

        die("Unable to save tracking update.");
    }
}
