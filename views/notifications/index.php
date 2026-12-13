
<?php
function notificationEscape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SwiftBox | Notifications</title>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/notifications.css">
</head>
<body>

<?php require 'views/layouts/sidebar.php'; ?>

<div class="main-content notifications-main">

    <div class="notifications-header">
        <div>
            <h1>Notifications</h1>
            <p>Stay updated with shipment activities and status changes.</p>
        </div>

        <div class="admin">
            <?= htmlspecialchars($_SESSION['user_name'] ?? 'Administrator') ?>
        </div>

        <?php if ((int) $stats['unread'] > 0): ?>
            <form method="POST" action="index.php?page=notifications_mark_all">
                <?= csrfField() ?>
                <button type="submit" class="mark-all-btn">
                    Mark All as Read
                </button>
            </form>
        <?php endif; ?>
    </div>

    <div class="notification-stats">

        <div class="notification-stat-card">
            <div class="stat-icon total-icon">▤</div>
            <div>
                <span>Total Notifications</span>
                <strong><?= (int) $stats['total'] ?></strong>
            </div>
        </div>

        <div class="notification-stat-card">
            <div class="stat-icon unread-icon">!</div>
            <div>
                <span>Unread</span>
                <strong><?= (int) $stats['unread'] ?></strong>
            </div>
        </div>

        <div class="notification-stat-card">
            <div class="stat-icon read-icon">✓</div>
            <div>
                <span>Read</span>
                <strong><?= (int) $stats['read_count'] ?></strong>
            </div>
        </div>

    </div>

    <div class="notification-list-card">

        <div class="notification-list-header">
            <div>
                <h2>Recent Notifications</h2>
                <p>Updates from your shipment tracking activities.</p>
            </div>

            <span class="notification-count">
                <?= (int) $stats['total'] ?> notifications
            </span>
        </div>

        <?php if ($notifications && $notifications->num_rows > 0): ?>

            <div class="notification-list">

                <?php while ($notification = $notifications->fetch_assoc()): ?>

                    <div class="notification-item <?= $notification['is_read'] ? 'is-read' : 'is-unread' ?>">

                        <div class="notification-icon">
                            <?= $notification['is_read'] ? '✓' : '!' ?>
                        </div>

                        <div class="notification-content">

                            <div class="notification-title-row">
                                <h3>
                                    Shipment Update

                                    <?php if (!(int) $notification['is_read']): ?>
                                        <span class="unread-dot"></span>
                                    <?php endif; ?>
                                </h3>

                                <span class="notification-date">
                                    <?= notificationEscape(date('d M Y, H:i', strtotime($notification['created_at']))) ?>
                                </span>
                            </div>

                            <p><?= notificationEscape($notification['message']) ?></p>

                            <div class="notification-details">
                                <span>
                                    Tracking Number:
                                    <strong><?= notificationEscape($notification['tracking_number'] ?? 'Unknown') ?></strong>
                                </span>

                                <span>
                                    Recipient:
                                    <strong><?= notificationEscape($notification['recipient_name'] ?? 'Unknown') ?></strong>
                                </span>
                            </div>

                        </div>

                        <div class="notification-actions">

                            <?php if (!(int) $notification['is_read']): ?>
                                <form method="POST" action="index.php?page=notifications_mark_read">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="id" value="<?= (int) $notification['id'] ?>">

                                    <button type="submit" class="notification-action-btn mark-read">
                                        Mark Read
                                    </button>
                                </form>
                            <?php endif; ?>

                            <form
                                method="POST"
                                action="index.php?page=notifications_delete"
                                onsubmit="return confirm('Delete this notification?');"
                            >
                            <?= csrfField() ?>
                                <input type="hidden" name="id" value="<?= (int) $notification['id'] ?>">

                                <button type="submit" class="notification-action-btn delete-notification">
                                    Delete
                                </button>
                            </form>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        <?php else: ?>

            <div class="empty-notifications">
                <div class="empty-icon">✓</div>
                <h3>You're all caught up!</h3>
                <p>New shipment notifications will appear here.</p>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
