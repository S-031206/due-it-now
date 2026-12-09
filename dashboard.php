<?php
require 'auth.php';
require_login();
$uid = $_SESSION['user_id'];

// Counts for the three stat cards
$stats = $conn->prepare("
    SELECT COUNT(*) AS total,
           COALESCE(SUM(status = 'Pending'), 0)   AS pending,
           COALESCE(SUM(status = 'Completed'), 0) AS completed
    FROM tasks WHERE user_id = ?");
$stats->execute([$uid]);
$s = array_map('intval', $stats->fetch());
$progress = $s['total'] ? round($s['completed'] / $s['total'] * 100) : 0;

// Next 3 pending tasks
$next = $conn->prepare("
    SELECT t.task_id, t.title, t.due_date, t.priority, s.subject_name
    FROM tasks t LEFT JOIN subjects s ON s.subject_id = t.subject_id
    WHERE t.user_id = ? AND t.status = 'Pending'
    ORDER BY t.due_date ASC, FIELD(t.priority, 'High', 'Medium', 'Low')
    LIMIT 3");
$next->execute([$uid]);
$upcoming = $next->fetchAll();

// This week (Sun-Sat) for the mini calendar
$today     = date('Y-m-d');
$weekStart = (new DateTime('today'))->modify('-' . date('w') . ' days');
$weekEnd   = (clone $weekStart)->modify('+6 days');

$wk = $conn->prepare("
    SELECT DATE(due_date) AS d, COUNT(*) AS n
    FROM tasks
    WHERE user_id = ? AND DATE(due_date) BETWEEN ? AND ?
    GROUP BY DATE(due_date)");
$wk->execute([$uid, $weekStart->format('Y-m-d'), $weekEnd->format('Y-m-d')]);
$weekCounts = $wk->fetchAll(PDO::FETCH_KEY_PAIR);   // ['2026-12-09' => 2, ...]

$hour = (int)date('G');
$greeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
$firstName = explode(' ', trim($_SESSION['name']))[0];

$pageTitle = 'Dashboard';
$active = 'home';
$bar = 'none';
require 'partials/header.php';
?>
<section class="greeting">
    <div>
        <h1><?= $greeting ?>,<br><?= e($firstName) ?>!</h1>
        <p>Let's be productive today!</p>
    </div>
    <a href="notifications.php" class="bell" aria-label="Notifications">
        <i class="ri-notification-3-line"></i>
        <?php if ($unread): ?><b><?= $unread ?></b><?php endif; ?>
    </a>
</section>

<section class="stat-row">
    <a href="tasks.php" class="stat">
        <i class="ri-file-list-3-line stat__total"></i>
        <strong><?= $s['total'] ?></strong><span>Total</span>
    </a>
    <a href="tasks.php" class="stat">
        <i class="ri-time-line stat__pending"></i>
        <strong><?= $s['pending'] ?></strong><span>Pending</span>
    </a>
    <a href="completed.php" class="stat">
        <i class="ri-checkbox-circle-fill stat__done"></i>
        <strong><?= $s['completed'] ?></strong><span>Completed</span>
    </a>
</section>

<div class="dash-grid">

    <!-- This Week strip -->
    <section class="panel week">
        <div class="panel__head">
            <h2>This Week</h2>
            <a href="calendar.php" class="view-all">Calendar <i class="ri-arrow-right-circle-line"></i></a>
        </div>
        <div class="week__grid">
            <?php for ($i = 0; $i < 7; $i++):
                $day  = (clone $weekStart)->modify("+$i days");
                $date = $day->format('Y-m-d'); ?>
                <a href="calendar.php?month=<?= $day->format('Y-m') ?>&date=<?= $date ?>"
                   class="week__day <?= $date === $today ? 'is-today' : '' ?>">
                    <small><?= $day->format('D') ?></small>
                    <strong><?= $day->format('j') ?></strong>
                    <span class="cal__dot <?= empty($weekCounts[$date]) ? 'is-empty' : '' ?>"></span>
                </a>
            <?php endfor; ?>
        </div>
    </section>

    <!-- Upcoming deadlines -->
    <section class="panel panel--deadlines">
        <div class="panel__head">
            <h2>Upcoming Deadlines</h2>
            <a href="tasks.php" class="view-all">View All <i class="ri-arrow-right-circle-line"></i></a>
        </div>
        <?php if (!$upcoming): ?>
            <p class="empty">No upcoming deadlines. <a href="add_task.php">Add a task</a></p>
        <?php else: foreach ($upcoming as $t):
            $overdue = $t['due_date'] < date('Y-m-d'); ?>
            <a href="add_task.php?edit=<?= $t['task_id'] ?>" class="deadline pri-<?= strtolower(e($t['priority'])) ?>">
                <span class="deadline__text">
                    <strong><?= e($t['title']) ?></strong>
                    <small><?= e($t['subject_name'] ?? 'No subject') ?></small>
                </span>
                <span class="date-pill <?= $overdue ? 'is-overdue' : '' ?>"><?= date('M j', strtotime($t['due_date'])) ?></span>
                <i class="ri-arrow-right-s-line"></i>
            </a>
        <?php endforeach; endif; ?>
    </section>

    <!-- Task progress -->
    <section class="panel panel--progress">
        <h2>Task Progress</h2>
        <div class="progress-circle" style="--p: <?= $progress ?>">
            <span><?= $progress ?> %</span>
        </div>
    </section>

</div>
<?php require 'partials/footer.php'; ?>
