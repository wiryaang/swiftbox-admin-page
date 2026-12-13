
<?php

class User
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Get all users
    public function getAllUsers()
    {
        $sql = "SELECT id, name, email, role, created_at
                FROM users
                ORDER BY created_at DESC";

        return $this->conn->query($sql);
    }

    // Get one user
    public function getUserById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, name, email, role
             FROM users
             WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Create user
    public function createUser($data)
    {
        $hashedPassword = password_hash(
            $data['password'],
            PASSWORD_DEFAULT
        );

        $stmt = $this->conn->prepare(
            "INSERT INTO users (name, email, password, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssss",
            $data['name'],
            $data['email'],
            $hashedPassword,
            $data['role']
        );

        return $stmt->execute();
    }

    // Update user
    public function updateUser($id, $data)
    {
        if (!empty($data['password'])) {
            $hashedPassword = password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            );

            $stmt = $this->conn->prepare(
                "UPDATE users
                 SET name = ?, email = ?, password = ?, role = ?
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "ssssi",
                $data['name'],
                $data['email'],
                $hashedPassword,
                $data['role'],
                $id
            );
        } else {
            $stmt = $this->conn->prepare(
                "UPDATE users
                 SET name = ?, email = ?, role = ?
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "sssi",
                $data['name'],
                $data['email'],
                $data['role'],
                $id
            );
        }

        return $stmt->execute();
    }

    // Delete user
    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}
