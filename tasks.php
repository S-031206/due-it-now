<?php
require 'auth.php';
require_login();
$uid = $_SESSION['user_id'];

/* -------- Quick actions from the task lists: complete / undo / delete -------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $taskId = (int)($_POST['task_id'] ?? 0);
    $back   = safe_back($_POST['back'] ?? 'tasks.php');

    if ($action === 'toggle') {
        // MySQL runs SET left to right, so completed_at sees the NEW status
        $conn->prepare("
            UPDATE tasks
            SET status = IF(status = 'Completed', 'Pending', 'Completed'),
                completed_at = IF(status = 'Completed', NOW(), NULL)
            WHERE task_id = ? AND user_id = ?")->execute([$taskId, $uid]);
    }
    if ($action === 'delete') {
        $conn->prepare("DELETE FROM notifications WHERE task_id = ? AND user_id = ?")->execute([$taskId, $uid]);
        $conn->prepare("DELETE FROM tasks WHERE task_id = ? AND user_id = ?")->execute([$taskId, $uid]);
        flash('Task deleted.');
    }
    header("Location: $back");
    exit;
}

/* -------- My Tasks list (pending only; finished ones live on completed.php) -------- */
$q        = trim($_GET['q'] ?? '');
$priority = in_array($_GET['priority'] ?? '', ['High', 'Medium', 'Low'], true) ? $_GET['priority'] : '';

$sql = "SELECT t.task_id, t.title, t.due_date, t.priority, s.subject_name
        FROM tasks t LEFT JOIN subjects s ON s.subject_id = t.subject_id
        WHERE t.user_id = ? AND t.status = 'Pending'";
$params = [$uid];
if ($q !== '')  { $sql .= " AND (t.title LIKE ? OR s.subject_name LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($priority)  { $sql .= " AND t.priority = ?"; $params[] = $priority; }
$sql .= " ORDER BY t.due_date ASC, FIELD(t.priority, 'High', 'Medium', 'Low')";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();

$self = 'tasks.php' . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '');

$pageTitle = 'My Tasks';
$active = 'tasks';
require 'partials/header.php';
?>
<form method="get" class="list-tools">
    <label class="search">
        <i class="ri-search-line"></i>
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search tasks...">
    </label>
    <div class="pills">
        <a href="tasks.php" class="pill <?= !$priority && $q === '' ? 'is-active' : '' ?>">All</a>
        <label class="pill pill--select <?= $priority ? 'is-active' : '' ?>">
            <select name="priority" onchange="this.form.submit()" aria-label="Filter by priority">
                <option value="">Priority</option>
                <?php foreach (['High', 'Medium', 'Low'] as $p): ?>
                    <option value="<?= $p ?>" <?= $priority === $p ? 'selected' : '' ?>><?= $p ?></option>
                <?php endforeach; ?>
            </select>
            <i class="ri-arrow-down-s-line"></i>
        </label>
    </div>
</form>

<?php if (!$tasks): ?>
    <p class="empty"><?= $q !== '' || $priority ? 'No tasks match.' : 'No pending tasks. Tap + to add one.' ?></p>
<?php else: ?>
    <ul class="task-list">
        <?php foreach ($tasks as $t):
            $overdue = $t['due_date'] < date('Y-m-d'); ?>
            <li class="task-card pri-<?= strtolower(e($t['priority'])) ?>">
                <form method="post">
                    <input type="hidden" name="action" value="toggle">
                    <input type="hidden" name="task_id" value="<?= $t['task_id'] ?>">
                    <input type="hidden" name="back" value="<?= e($self) ?>">
                    <button class="checkbox" aria-label="Mark as completed"></button>
                </form>
                <div class="task-card__text">
                    <strong><?= e($t['title']) ?></strong>
                    <small><?= e($t['subject_name'] ?? 'No subject') ?></small>
                </div>
                <span class="task-card__date <?= $overdue ? 'is-overdue' : '' ?>"><?= date('M j', strtotime($t['due_date'])) ?></span>
                <details class="kebab">
                    <summary aria-label="More options"><i class="ri-more-2-fill"></i></summary>
                    <div class="kebab__menu">
                        <a href="add_task.php?edit=<?= $t['task_id'] ?>"><i class="ri-pencil-line"></i> Edit</a>
                        <form method="post" onsubmit="return confirm('Delete this task?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="task_id" value="<?= $t['task_id'] ?>">
                            <input type="hidden" name="back" value="<?= e($self) ?>">
                            <button class="danger"><i class="ri-delete-bin-line"></i> Delete</button>
                        </form>
                    </div>
                </details>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<a href="add_task.php" class="fab" aria-label="Add task"><i class="ri-add-line"></i></a>
<?php require 'partials/footer.php'; ?>
