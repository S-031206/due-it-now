<?php
require 'auth.php';
require_login();

$stmt = $conn->prepare("SELECT name, email FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$pageTitle = 'Profile';
$active = 'profile';
$bar = 'dcrl';
$barRight = '<a href="settings.php" aria-label="Settings"><i class="ri-settings-3-fill"></i></a>';
require 'partials/header.php';
?>
<section class="profile">
    <div class="profile__user">
        <i class="ri-account-circle-line profile__avatar"></i>
        <div>
            <h2><?= e($user['name']) ?></h2>
            <small><?= e($user['email']) ?></small>
        </div>
    </div>

    <div class="profile__tag">Language: English</div>

</section>
<?php require 'partials/footer.php'; ?>
