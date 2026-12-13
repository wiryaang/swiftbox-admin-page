
<?php

class Shipment
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAll($search = '')
    {
        $sql = "SELECT * FROM shipments";

        if (!empty($search)) {
            $sql .= " WHERE tracking_number LIKE ?";
            $stmt = $this->conn->prepare($sql);
            $keyword = "%" . $search . "%";
            $stmt->bind_param("s", $keyword);
            $stmt->execute();

            return $stmt->get_result();
        }

        return $this->conn->query(
            $sql . " ORDER BY created_at DESC"
        );
    }

    public function create($data)
    {
        $sql = "INSERT INTO shipments
        (tracking_number, sender_name, recipient_name,
        recipient_address, recipient_phone, description)
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssss",
            $data['tracking_number'],
            $data['sender_name'],
            $data['recipient_name'],
            $data['recipient_address'],
            $data['recipient_phone'],
            $data['description']
        );

        return $stmt->execute();
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM shipments WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

public function update($id, $data)
{
    $sql = "UPDATE shipments SET
            sender_name = ?,
            recipient_name = ?,
            recipient_address = ?,
            recipient_phone = ?,
            description = ?
            WHERE id = ?";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param(
        "sssssi",
        $data['sender_name'],
        $data['recipient_name'],
        $data['recipient_address'],
        $data['recipient_phone'],
        $data['description'],
        $id
    );

    return $stmt->execute();
}

public function delete($id)
{
    $this->conn->begin_transaction();

    try {
        $tables = ['tracking_updates', 'dispatches', 'notifications'];

        foreach ($tables as $table) {
            $stmt = $this->conn->prepare(
                "DELETE FROM $table WHERE shipment_id = ?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
        }

        $stmt = $this->conn->prepare(
            "DELETE FROM shipments WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            throw new Exception("Shipment not found.");
        }

        $stmt->close();
        $this->conn->commit();

        return true;

    } catch (Throwable $e) {
        $this->conn->rollback();
        return false;
    }
}
}
