
<?php

class Notification
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAllNotifications()
    {
        $sql = "SELECT n.*, s.tracking_number, s.recipient_name
                FROM notifications n
                LEFT JOIN shipments s ON n.shipment_id = s.id
                ORDER BY n.created_at DESC";

        return $this->conn->query($sql);
    }

    public function getNotificationStats()
    {
        $sql = "SELECT
                    COUNT(*) AS total,
                    SUM(CASE WHEN is_read = 0 THEN 1 ELSE 0 END) AS unread,
                    SUM(CASE WHEN is_read = 1 THEN 1 ELSE 0 END) AS read_count
                FROM notifications";

        return $this->conn->query($sql)->fetch_assoc();
    }

    public function markAsRead($id)
    {
        $stmt = $this->conn->prepare(
            "UPDATE notifications SET is_read = 1 WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function markAllAsRead()
    {
        return $this->conn->query(
            "UPDATE notifications SET is_read = 1 WHERE is_read = 0"
        );
    }

    public function deleteNotification($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM notifications WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
