
<?php

class Dispatch
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAllDispatches()
    {
        $sql = "SELECT
                    d.id,
                    d.shipment_id,
                    d.driver_id,
                    d.dispatch_date,
                    d.status,
                    s.tracking_number,
                    s.recipient_name,
                    s.recipient_address,
                    dr.name AS driver_name,
                    dr.phone AS driver_phone
                FROM dispatches d
                JOIN shipments s ON d.shipment_id = s.id
                JOIN drivers dr ON d.driver_id = dr.id
                ORDER BY d.dispatch_date DESC";

        return $this->conn->query($sql);
    }

    public function getAvailableShipments()
    {
        $sql = "SELECT id, tracking_number, recipient_name
                FROM shipments
                WHERE id NOT IN (
                    SELECT shipment_id
                    FROM dispatches
                    WHERE status IN ('assigned', 'in_progress')
                )
                ORDER BY created_at DESC";

        return $this->conn->query($sql);
    }

    public function getAvailableDrivers()
    {
        return $this->conn->query(
            "SELECT id, name, phone
             FROM drivers
             WHERE status = 'available'
             ORDER BY name ASC"
        );
    }

    public function getDispatchById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM dispatches WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function createDispatch($shipmentId, $driverId)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO dispatches (shipment_id, driver_id, status)
             VALUES (?, ?, 'assigned')"
        );

        $stmt->bind_param("ii", $shipmentId, $driverId);

        if (!$stmt->execute()) {
            return false;
        }

        $this->updateDriverStatus($driverId, 'busy');

        return true;
    }

    public function updateDispatch($id, $shipmentId, $driverId, $status)
    {
        $current = $this->getDispatchById($id);

        if (!$current) {
            return false;
        }

        $stmt = $this->conn->prepare(
            "UPDATE dispatches
             SET shipment_id = ?, driver_id = ?, status = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "iisi",
            $shipmentId,
            $driverId,
            $status,
            $id
        );

        if (!$stmt->execute()) {
            return false;
        }

        $this->refreshDriverStatus((int) $current['driver_id']);
        $this->refreshDriverStatus($driverId);

        return true;
    }

    public function updateDispatchStatus($id, $status)
    {
        $dispatch = $this->getDispatchById($id);

        if (!$dispatch) {
            return false;
        }

        $stmt = $this->conn->prepare(
            "UPDATE dispatches SET status = ? WHERE id = ?"
        );

        $stmt->bind_param("si", $status, $id);

        if (!$stmt->execute()) {
            return false;
        }

        $this->refreshDriverStatus((int) $dispatch['driver_id']);

        return true;
    }

    public function deleteDispatch($id)
    {
        $dispatch = $this->getDispatchById($id);

        if (!$dispatch) {
            return false;
        }

        $stmt = $this->conn->prepare(
            "DELETE FROM dispatches WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) {
            return false;
        }

        $this->refreshDriverStatus((int) $dispatch['driver_id']);

        return true;
    }

    private function updateDriverStatus($driverId, $status)
    {
        $stmt = $this->conn->prepare(
            "UPDATE drivers SET status = ? WHERE id = ?"
        );

        $stmt->bind_param("si", $status, $driverId);
        return $stmt->execute();
    }

    private function refreshDriverStatus($driverId)
    {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS active_count
             FROM dispatches
             WHERE driver_id = ?
             AND status IN ('assigned', 'in_progress')"
        );

        $stmt->bind_param("i", $driverId);
        $stmt->execute();

        $result = $stmt->get_result()->fetch_assoc();

        $status = $result['active_count'] > 0
            ? 'busy'
            : 'available';

        $this->updateDriverStatus($driverId, $status);
    }
}
