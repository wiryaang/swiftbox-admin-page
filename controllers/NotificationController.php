
<?php

require_once __DIR__ . '/../models/Notification.php';

class NotificationController
{
    private $notification;

    public function __construct($conn)
    {
        $this->notification = new Notification($conn);
    }

    public function index()
    {
        $notifications = $this->notification->getAllNotifications();
        $stats = $this->notification->getNotificationStats();

        require __DIR__ . '/../views/notifications/index.php';
    }

    public function markRead()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $this->notification->markAsRead((int) $_POST['id']);
        }

        header("Location: index.php?page=notifications");
        exit;
    }

    public function markAllRead()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->notification->markAllAsRead();
        }

        header("Location: index.php?page=notifications");
        exit;
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
            $this->notification->deleteNotification((int) $_POST['id']);
        }

        header("Location: index.php?page=notifications");
        exit;
    }
}
