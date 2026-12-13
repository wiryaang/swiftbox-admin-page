
<?php

class Tracking
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAllShipments()
    {
        return $this->conn->query(
            "SELECT * FROM shipments ORDER BY created_at DESC"
        );
    }

    public function getHistory($shipmentId)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM tracking_updates
             WHERE shipment_id = ?
             ORDER BY updated_at DESC"
        );

        $stmt->bind_param("i", $shipmentId);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function addUpdate($data)
    {
        $this->conn->begin_transaction();

        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO tracking_updates
                (shipment_id, status, location, description)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "isss",
                $data['shipment_id'],
                $data['status'],
                $data['location'],
                $data['description']
            );

            $stmt->execute();
            $stmt->close();

            $stmt = $this->conn->prepare(
                "UPDATE shipments SET status = ? WHERE id = ?"
            );

            $stmt->bind_param(
                "si",
                $data['status'],
                $data['shipment_id']
            );

            $stmt->execute();
            $stmt->close();

            $message = "Shipment status updated to " .
                ucwords(str_replace('_', ' ', $data['status'])) .
                " at " . $data['location'];

            $stmt = $this->conn->prepare(
                "INSERT INTO notifications (shipment_id, message)
                 VALUES (?, ?)"
            );

            $stmt->bind_param(
                "is",
                $data['shipment_id'],
                $message
            );

            $stmt->execute();
            $stmt->close();

            $this->conn->commit();

            return true;

        } catch (Throwable $e) {
            $this->conn->rollback();
            return false;
        }
    }
}
