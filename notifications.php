<?php
require 'auth.php';
require_login();
$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'read_all') {
        $conn->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? AND notify_at <= NOW()")->execute([$uid]);
    } elseif (($_POST['action'] ?? '') === 'read') {
        $conn->prepare("UPDATE notifications SET is_read = 1 WHERE notification_id = ? AND user_id = ?")->execute([(int)$_POST['notification_id'], $uid]);
    }
    header('Location: notifications.php');
    exit;
}

// Reminders that have arrived (scheduled for now or earlier)
$stmt = $conn->prepare("
    SELECT n.notification_id, n.message, n.notify_at, n.is_read, t.task_id, t.status
    FROM notifications n JOIN tasks t ON t.task_id = n.task_id
    WHERE n.user_id = ? AND n.notify_at <= NOW()
    ORDER BY n.is_read ASC, n.notify_at DESC
    LIMIT 50");
$stmt->execute([$uid]);
$items = $stmt->fetchAll();

$pageTitle = 'Notifications';
$active = 'home';
$back = 'dashboard.php';
require 'partials/header.php';
?>
<?php if ($unread): ?>
    <form method="post" class="notif-tools">
        <input type="hidden" name="action" value="read_all">
        <button class="link-btn">Mark all as read</button>
    </form>
<?php endif; ?>

<?php if (!$items): ?>
    <p class="empty">You're all caught up. Reminders arrive at 8:00 AM the day before a task is due.</p>
<?php else: ?>
    <ul class="task-list task-list--spaced">
        <?php foreach ($items as $n): ?>
            <li class="task-card notif <?= $n['is_read'] ? '' : 'is-unread' ?>">
                <i class="ri-alarm-line notif__icon"></i>
                <div class="task-card__text">
                    <strong><?= e($n['message']) ?></strong>
                    <small><?= date('M j, g:i A', strtotime($n['notify_at'])) ?><?= $n['status'] === 'Completed' ? ' · done' : '' ?></small>
                </div>
                <?php if (!$n['is_read']): ?>
                    <form method="post">
                        <input type="hidden" name="action" value="read">
                        <input type="hidden" name="notification_id" value="<?= $n['notification_id'] ?>">
                        <button class="icon-btn" aria-label="Mark as read"><i class="ri-check-line"></i></button>
                    </form>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require 'partials/footer.php'; ?>
