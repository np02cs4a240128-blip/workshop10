<?php
require 'session.php';
require 'db.php';

$userEmail = null;

if (is_logged_in()) {
    $stmt = $pdo->prepare('SELECT email FROM users WHERE id = :id');
    $stmt->execute([':id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    if ($user) {
        $userEmail = $user['email'];
    } else {

        $_SESSION = [];
        session_destroy();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <div class="top-links">
        <a href="index.php">← Back to Home</a>
    </div>

    <section class="card">
        <header class="card-header">
            <div class="stack">
                <div class="tag">
                    <span class="tag-dot"></span>
                    <span>Dashboard</span>
                </div>
                <h1 class="card-title">Your space</h1>
                <p class="card-subtitle">
                    <?php if ($userEmail): ?>
                        Secure area accessible only after login.
                    <?php else: ?>
                        Sign in to view your secure dashboard.
                    <?php endif; ?>
                </p>
            </div>
        </header>

        <?php if ($userEmail): ?>
            <p class="text-muted">
                Signed in as
                <strong><?php echo htmlspecialchars($userEmail, ENT_QUOTES, 'UTF-8'); ?></strong>
            </p>

            <div class="actions-row">
                <form method="post" action="logout.php">
                    <button type="submit" class="btn btn-secondary">Log out</button>
                </form>
            </div>
        <?php else: ?>
            <p class="text-muted">
                You are not logged in. Use one of the options below to continue.
            </p>

            <div class="actions-row">
                <a href="login.php" class="btn btn-primary">Log in</a>
                <a href="signup.php" class="btn btn-secondary">Sign up</a>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>