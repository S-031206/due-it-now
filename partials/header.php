<?php
// Top of every logged-in screen.
// Before including, set:
//   $pageTitle  - text in the top bar
//   $active     - which bottom-nav icon is highlighted: home | tasks | add | completed | profile
//   $bar        - 'plain' (peach, default), 'maroon' (Profile/Settings style) or 'none'
//   $back       - optional link for the "<" back arrow
//   $barRight   - optional HTML for the right side of the top bar
$uid = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0 AND notify_at <= NOW()");
$stmt->execute([$uid]);
$unread = (int)$stmt->fetchColumn();

$bar = $bar ?? 'plain';
$bodyClass = 'app';
require __DIR__ . '/head.php';
?>
<div class="phone">
    <?php if ($bar !== 'none'): ?>
        <header class="topbar topbar--<?= e($bar) ?>">
            <?php if (!empty($back)): ?>
                <a href="<?= e($back) ?>" class="topbar__side topbar__back" aria-label="Back"><i class="ri-arrow-left-s-line"></i></a>
            <?php else: ?>
                <span class="topbar__side"></span>
            <?php endif; ?>
            <h1><?= e($pageTitle) ?></h1>
            <span class="topbar__side topbar__right"><?= $barRight ?? '' ?></span>
        </header>
    <?php endif; ?>
    <main class="screen">
        <?= flash() ?>
