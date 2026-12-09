<?php
require 'auth.php';
require_login();

$pageTitle = 'About Us';
$active = 'profile';
$back = 'settings.php';
require 'partials/header.php';
?>
<article class="about">
    <h2>Mission</h2>
    <p>Due It Now is designed for students who need an organized and convenient way to manage their academic responsibilities.</p>

    <h2>Vision</h2>
    <p>Due It Now is designed for students who need an organized and convenient way to manage their academic responsibilities.</p>

    <h2>Team</h2>
    <p>
        Ejercito, Jacob Joseph C.<br>
        Lewis, Xavier G.<br>
        Madrid, Ichiro Donn L.<br>
        Sison, Sweet Rhizzawelle M.
    </p>
</article>
<?php require 'partials/footer.php'; ?>
