<?php
require 'auth.php';
require_login();
$uid = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT t.task_id, t.title, t.due_date, t.completed_at, s.subject_name
    FROM tasks t LEFT JOIN subjects s ON s.subject_id = t.subject_id
    WHERE t.user_id = ? AND t.status = 'Completed'
    ORDER BY t.completed_at DESC");
$stmt->execute([$uid]);
$tasks = $stmt->fetchAll();

$pageTitle = 'Completed';
$active = 'completed';
require 'partials/header.php';
?>
<?php if (!$tasks): ?>
    <p class="empty">No completed tasks yet. Tick a task on <a href="tasks.php">My Tasks</a> when it's done.</p>
<?php else: ?>
    <ul class="task-list task-list--spaced">
        <?php foreach ($tasks as $t): ?>
            <li class="task-card is-done">
                <form method="post" action="tasks.php">
                    <input type="hidden" name="action" value="toggle">
                    <input type="hidden" name="task_id" value="<?= $t['task_id'] ?>">
                    <input type="hidden" name="back" value="completed.php">
                    <button class="checkbox is-checked" aria-label="Mark as pending"><i class="ri-check-line"></i></button>
                </form>
                <div class="task-card__text">
                    <strong><?= e($t['title']) ?></strong>
                    <small><?= e($t['subject_name'] ?? 'No subject') ?></small>
                </div>
                <span class="task-card__date"><?= date('M j', strtotime($t['due_date'])) ?></span>
                <details class="kebab">
                    <summary aria-label="More options"><i class="ri-more-2-fill"></i></summary>
                    <div class="kebab__menu">
                        <form method="post" action="tasks.php">
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="task_id" value="<?= $t['task_id'] ?>">
                            <input type="hidden" name="back" value="completed.php">
                            <button><i class="ri-arrow-go-back-line"></i> Mark as pending</button>
                        </form>
                        <form method="post" action="tasks.php" onsubmit="return confirm('Delete this task?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="task_id" value="<?= $t['task_id'] ?>">
                            <input type="hidden" name="back" value="completed.php">
                            <button class="danger"><i class="ri-delete-bin-line"></i> Delete</button>
                        </form>
                    </div>
                </details>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require 'partials/footer.php'; ?>
