
<?php

class Driver
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getAllDrivers()
    {
        $sql = "SELECT * FROM drivers ORDER BY created_at DESC";
        return $this->conn->query($sql);
    }

    public function getDriverById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM drivers WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function createDriver($data)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO drivers (name, phone, email, status)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $data['name'],
            $data['phone'],
            $data['email'],
            $data['status']
        );

        return $stmt->execute();
    }

    public function updateDriver($id, $data)
    {
        $stmt = $this->conn->prepare(
            "UPDATE drivers
             SET name = ?, phone = ?, email = ?, status = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "ssssi",
            $data['name'],
            $data['phone'],
            $data['email'],
            $data['status'],
            $id
        );

        return $stmt->execute();
    }

    public function deleteDriver($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM drivers WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}
