<?php
require 'auth.php';
if (!empty($_SESSION['user_id'])) { header('Location: dashboard.php'); exit; }

$errors = [];
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    if ($name === '')                               $errors[] = 'Please enter your full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (strlen($password) < 8)                      $errors[] = 'Password must be at least 8 characters.';

    if (!$errors) {
        $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'An account with that email already exists.';
        } else {
            $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$conn->lastInsertId();
            $_SESSION['name'] = $name;
            header('Location: dashboard.php');
            exit;
        }
    }
}

$pageTitle = 'Sign up';
$bodyClass = 'public';
require 'partials/head.php';
?>
<div class="phone">
    <main class="auth">
        <h1>Create Account</h1>
        <p class="auth__sub">Start organizing your tasks today!</p>

        <?php if ($errors): ?>
            <div class="flash flash--error"><?php foreach ($errors as $err) echo e($err) . '<br>'; ?></div>
        <?php endif; ?>

        <form method="post" class="auth__form">
            <label class="field">
                <i class="ri-user-fill"></i>
                <input type="text" name="name" placeholder="Full Name" value="<?= e($name) ?>" required>
            </label>
            <label class="field">
                <i class="ri-mail-line"></i>
                <input type="email" name="email" placeholder="Email Address" value="<?= e($email) ?>" required>
            </label>
            <label class="field">
                <i class="ri-lock-line"></i>
                <input type="password" name="password" id="pw" placeholder="Password" minlength="8" required>
                <button type="button" class="field__eye" aria-label="Show password"
                        onclick="var p=document.getElementById('pw'); var show=p.type==='password'; p.type=show?'text':'password'; this.firstElementChild.className=show?'ri-eye-line':'ri-eye-off-line';">
                    <i class="ri-eye-off-line"></i>
                </button>
            </label>

            <button type="submit" class="btn btn-maroon btn-block btn-gap">Sign Up</button>
            <p class="auth__switch">Already have an account? <a href="login.php">Log in</a></p>
        </form>
    </main>
</div>
</body>
</html>
