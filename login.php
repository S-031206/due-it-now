<?php
require 'auth.php';
if (!empty($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }

$error = '';
$email = trim($_POST['email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("SELECT user_id, name, password_hash FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['user_id'];
        $_SESSION['name'] = $user['name'];
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Incorrect email or password.';
}
if (isset($_GET['forgot'])) {
    $error = 'Password reset is not available yet. Please contact your administrator.';
}

$pageTitle = 'Log in';
$bodyClass = 'public';
require 'partials/head.php';
?>
<div class="phone">
    <main class="auth">
        <h1>Welcome Back!</h1>
        <p class="auth__sub">Log in to continue to your academic planner.</p>

        <?= flash() ?>
        <?php if ($error): ?><div class="flash flash--error"><?= e($error) ?></div><?php endif; ?>

        <form method="post" class="auth__form">
            <label class="field">
                <i class="ri-mail-line"></i>
                <input type="email" name="email" placeholder="Email Address" value="<?= e($email) ?>" required>
            </label>
            <label class="field">
                <i class="ri-lock-line"></i>
                <input type="password" name="password" placeholder="Password" required>
            </label>
            <a href="login.php?forgot=1" class="auth__forgot">Forgot Password?</a>

            <button type="submit" class="btn btn-coral btn-block">Log In</button>
            <span class="auth__or">or</span>
            <a href="register.php" class="btn btn-maroon btn-block">Sign Up</a>
        </form>
    </main>
</div>
</body>
</html>
