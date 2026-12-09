<?php
require 'auth.php';
$loggedIn = !empty($_SESSION['user_id']);
$pageTitle = 'Due It Now - Landing Page';
$bodyClass = 'public';
require 'partials/head.php';
?>
<div class="phone">
    <!--=================HEADER==============-->
    <header class="header" id="header">
        <a href="landingpage.php" class="nav__logo">
            <img src="assetsproj/logoDIN.png" alt="Logo Image" class="logo__pic">Due It Now
        </a>
        <!-----------login links--------------->
        <nav class="header__links">
            <?php if ($loggedIn): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php" class="btn-small">Log out</a>
            <?php else: ?>
                <a href="login.php" class="login-btn">Log in</a>
                <a href="register.php" class="btn-small">Sign up</a>
            <?php endif; ?>
        </nav>
    </header>

    <!--=================HERO==============-->
    <main class="landing">
        <section class="hero-card">
            <p class="hero-card__tag">Your Academic Planner</p>
            <h1 class="hero-card__title">Plan. Organize. Achieve.</h1>
            <div class="hero-card__row">
                <div>
                    <p class="hero-card__text">Due It Now let's you organize every assignment, deadlines, and exams all in one place.</p>
                    <a href="<?= $loggedIn ? 'dashboard.php' : 'register.php' ?>" class="btn btn-coral btn-pill">
                        Get Started <i class="ri-arrow-right-line"></i>
                    </a>

                </div>
                <picture>
    <source media="(min-width: 1150px)" srcset="assetsproj/DboardDT.png">
    <source media="(min-width: 600px)"  srcset="assetsproj/DboardT.png">
    <img src="assetsproj/Dboard.png" alt="Due It Now dashboard preview" class="hero-card__img">
</picture>
                </div>
                </section>
                <section class="how">
                    <h2>How It Works</h2>
                    <div class="steps">
                    <div class="card"><h3>1</h3><p>Plan</p><p>Sign up and define your priority.</p></div>
                    <div class="card"><h3>2</h3><p>Organize</p><p>Fill-up Task Title, Subject, Description, Due Date, and set the Priority Level.</p></div>
                    <div class="card"><h3>3</h3><p>Achieve</p><p>Check things as you go and stay ahead of every deadline.</p></div>
                     </div>
        </section>
    </main>
</div>
</body>
</html>
