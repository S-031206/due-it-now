<?php
// Bottom navigation bar (phones/tablets): home, tasks, calendar, add task, completed, profile
// key => [link, normal icon, active icon, label]
$nav = [
    'home'      => ['dashboard.php', 'ri-home-5-fill',          'ri-home-5-fill',          'Home'],
    'tasks'     => ['tasks.php',     'ri-list-check-3',         'ri-list-check-3',         'My Tasks'],
    'calendar'  => ['calendar.php',  'ri-calendar-2-line',      'ri-calendar-2-fill',      'Calendar'],
    'add'       => ['add_task.php',  'ri-add-circle-line',      'ri-add-circle-fill',      'Add Task'],
    'completed' => ['completed.php', 'ri-checkbox-circle-fill', 'ri-checkbox-circle-fill', 'Completed'],
    'profile'   => ['profile.php',   'ri-account-circle-line',  'ri-account-circle-fill',  'Profile'],
];

// Sidebar (desktop only, shown by CSS at 1150px+)
// key => [link, icon, label]
$side = [
    'home'      => ['dashboard.php', 'ri-dashboard-line',       'Dashboard'],
    'tasks'     => ['tasks.php',     'ri-list-check-3',         'My Tasks'],
    'calendar'  => ['calendar.php',  'ri-calendar-2-line',      'Calendar'],
    'add'       => ['add_task.php',  'ri-add-circle-line',      'Add Task'],
    'completed' => ['completed.php', 'ri-checkbox-circle-line', 'Completed'],
];
?>
    </main>
    <nav class="bottom-nav">
        <?php foreach ($nav as $key => [$href, $icon, $iconOn, $label]):
            $on = ($active ?? '') === $key; ?>
            <a href="<?= $href ?>" class="<?= $on ? 'is-active' : '' ?>" aria-label="<?= $label ?>" title="<?= $label ?>">
                <i class="<?= $on ? $iconOn : $icon ?>"></i>
            </a>
        <?php endforeach; ?>
    </nav>

    <aside class="sidebar">
        <a href="dashboard.php" class="sidebar__logo">
            Due It Now <small>Plan. Organize. Achieve.</small>
        </a>
        <nav class="sidebar__nav">
            <?php foreach ($side as $key => [$href, $icon, $label]): ?>
                <a href="<?= $href ?>" class="<?= ($active ?? '') === $key ? 'is-active' : '' ?>">
                    <i class="<?= $icon ?>"></i> <?= $label ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar__bottom">
            <a href="settings.php"><i class="ri-settings-3-line"></i> Settings</a>
            <a href="about.php"><i class="ri-information-line"></i> About Us</a>
            <a href="profile.php" class="sidebar__user<?= ($active ?? '') === 'profile' ? ' is-active' : '' ?>">
                <i class="ri-account-circle-line"></i> <?= e($_SESSION['name'] ?? '') ?>
            </a>
        </div>
    </aside>
</div>
<script>
// Close any open "⋮" menu when tapping elsewhere
document.addEventListener('click', function (e) {
    document.querySelectorAll('details.kebab[open]').forEach(function (d) {
        if (!d.contains(e.target)) d.removeAttribute('open');
    });
});
</script>
<?php if (file_exists(__DIR__ . '/../assetsproj/js/app.js')): ?>
<script src="assetsproj/js/app.js?v=<?= filemtime(__DIR__ . '/../assetsproj/js/app.js') ?>"></script>
<?php endif; ?>
</body>
</html>
