<?php
require 'session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <section class="card">
        <header class="card-header">
            <div class="stack">
                <div class="tag">
                    <span class="tag-dot"></span>
                    <span>LOGIN SYSTEM</span>
                </div>
                <h1 class="card-title">Secure PHP Login</h1>
                <p class="card-subtitle">
                    A minimal, hardened login system with modern UI.
                </p>
            </div>
        </header>

        <?php if (is_logged_in()): ?>
            <p class="text-muted">
                You are currently logged in. Head to your dashboard or log out.
            </p>
            <div class="actions-row">
                <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>

                <form method="post" action="logout.php">
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
            </div>
        <?php else: ?>
            <p class="text-muted">
                Start by logging in if you already have an account,
                or create a new one in a few seconds.
            </p>
            <div class="actions-row">
                <a href="login.php" class="btn btn-primary">Login</a>
                <a href="signup.php" class="btn btn-secondary">Sign Up</a>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>