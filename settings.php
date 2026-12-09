<?php
require 'auth.php';
require_login();

$pageTitle = 'Settings';
$active = 'profile';
$bar = 'dcrl';
$back = 'profile.php';
require 'partials/header.php';
?>
<section class="settings">
    <a href="notifications.php" class="settings__item"><i class="ri-notification-3-line"></i> Notifications
<i class="ri-arrow-right-s-line settings__arrow"></i></a>
    <a href="about.php" class="settings__item"><i class="ri-information-line"></i> About Us
<i class="ri-arrow-right-s-line settings__arrow"></i></a>
<a href="logout.php" class="settings__item settings__item--danger"><i class="ri-logout-box-r-line"></i> Log out
<i class="ri-arrow-right-s-line settings__arrow"></i></a>
</section>
<?php require 'partials/footer.php'; ?>
