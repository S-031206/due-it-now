<?php
require 'auth.php';
require_login();
$uid = $_SESSION['user_id'];

/* ---------- Which month to show (?month=2026-12) ---------- */
$month = $_GET['month'] ?? date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
    $month = date('Y-m');
}
$first        = new DateTime($month . '-01');
$daysInMonth  = (int) $first->format('t');   // 28-31
$startWeekday = (int) $first->format('w');   // 0 = Sunday
$prevMonth    = (clone $first)->modify('-1 month')->format('Y-m');
$nextMonth    = (clone $first)->modify('+1 month')->format('Y-m');
$today        = date('Y-m-d');

/* ---------- Which day is selected (?date=2026-12-09) ---------- */
$selected = $_GET['date'] ?? '';
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $selected) || substr($selected, 0, 7) !== $month) {
    // default: today if viewing this month, otherwise the 1st
    $selected = ($month === date('Y-m')) ? $today : $first->format('Y-m-d');
}

/* ---------- This month's tasks, grouped by day ---------- */
$q = $conn->prepare("
    SELECT t.task_id, t.title, t.due_date, t.priority, t.status, s.subject_name
    FROM tasks t LEFT JOIN subjects s ON s.subject_id = t.subject_id
    WHERE t.user_id = ? AND DATE(t.due_date) BETWEEN ? AND ?
    ORDER BY t.due_date ASC, FIELD(t.priority, 'High', 'Medium', 'Low')");
$q->execute([$uid, $first->format('Y-m-01'), $first->format('Y-m-t')]);

$tasksByDay = [];
foreach ($q->fetchAll() as $t) {
    $tasksByDay[substr($t['due_date'], 0, 10)][] = $t;
}
$dayTasks = $tasksByDay[$selected] ?? [];

$pageTitle = 'Calendar';
$active = 'calendar';
$bar = 'plain';
require 'partials/header.php';
?>
<!-- ========== Month grid ========== -->
<section class="cal">
    <div class="cal__head">
        <a href="?month=<?= $prevMonth ?>" class="icon-btn" aria-label="Previous month">
            <i class="ri-arrow-left-s-line"></i>
        </a>
        <h2><?= $first->format('F Y') ?></h2>
        <a href="?month=<?= $nextMonth ?>" class="icon-btn" aria-label="Next month">
            <i class="ri-arrow-right-s-line"></i>
        </a>
    </div>

    <div class="cal__grid">
        <?php foreach (['S', 'M', 'T', 'W', 'T', 'F', 'S'] as $dow): ?>
            <span class="cal__dow"><?= $dow ?></span>
        <?php endforeach; ?>

        <?php for ($i = 0; $i < $startWeekday; $i++): ?>
            <span></span>
        <?php endfor; ?>

        <?php for ($d = 1; $d <= $daysInMonth; $d++):
            $date    = sprintf('%s-%02d', $month, $d);
            $classes = 'cal__day';
            if ($date === $today)    $classes .= ' is-today';
            if ($date === $selected) $classes .= ' is-selected';
            $tasks = $tasksByDay[$date] ?? [];
        ?>
            <a href="?month=<?= $month ?>&date=<?= $date ?>" class="<?= $classes ?>">
                <?= $d ?>
                                <?php if ($tasks): ?>
                    <span class="cal__dot"></span>
                <?php endif; ?>
            </a>
        <?php endfor; ?>
    </div>
</section>

<!-- ========== Tasks on the selected day ========== -->
<h2 class="cal__day-title"><?= (new DateTime($selected))->format('l, M j') ?></h2>

<?php if (!$dayTasks): ?>
    <p class="empty">No tasks due this day. <a href="add_task.php">Add a task</a></p>
<?php else: ?>
    <ul class="task-list">
        <?php foreach ($dayTasks as $t):
            $done = ($t['status'] === 'Completed'); ?>
            <li>
                <a href="add_task.php?edit=<?= $t['task_id'] ?>"
                   class="task-card pri-<?= strtolower(e($t['priority'])) ?><?= $done ? ' is-done' : '' ?>"
                   style="text-decoration: none;">
                    <span class="task-card__text">
                        <strong><?= e($t['title']) ?></strong>
                        <small><?= e($t['subject_name'] ?? 'No subject') ?></small>
                    </span>
                    <?php if ($done): ?>
                        <i class="ri-checkbox-circle-fill stat__done" style="font-size: 1.3rem;"></i>
                    <?php else: ?>
                        <i class="ri-arrow-right-s-line"></i>
                    <?php endif; ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require 'partials/footer.php'; ?>