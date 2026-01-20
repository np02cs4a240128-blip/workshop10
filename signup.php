<?php
require 'session.php';
require 'db.php';

$errors = [];
$email_value = ''; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $email_value = $_POST['email'] ?? ''; 

    if (!$email) {
        $errors[] = 'Please enter a valid email address.';
    }

    $password = $_POST['password'] ?? '';

    if ($password === '') {
        $errors[] = 'Password is required.';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    }

    if (!$errors) {
        // Hash password securely
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare('INSERT INTO users (email, password) VALUES (:email, :password)');
        try {
            $stmt->execute([
                ':email'    => $email,
                ':password' => $passwordHash,
            ]);

            header('Location: login.php?signup=success');
            exit;
        } catch (PDOException $e) {
     
            if ($e->getCode() === '23000') {
                $errors[] = 'This email is already registered.';
            } else {
                $errors[] = 'An error occurred. Please try again later.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up · Workshop10</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <div class="top-links">
        <span>Already have an account? <a href="login.php">Sign in</a></span>
    </div>

    <section class="card">
        <header class="card-header">
            <div class="stack">
                <div class="tag">
                    <span class="tag-dot"></span>
                    <span>Create Account</span>
                </div>
                <h1 class="card-title">Join Workshop10</h1>
                <p class="card-subtitle">Create a secure account to access your dashboard.</p>
            </div>
        </header>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <ul style="padding-left: 1.1rem; margin: 0;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="signup.php" novalidate>
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email"
                       id="email"
                       name="email"
                       required
                       autocomplete="email"
                       placeholder="you@example.com"
                       value="<?php echo htmlspecialchars($email_value, ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="form-group">
                <label for="password">Password (min 8 characters)</label>
                <input type="password"
                       id="password"
                       name="password"
                       required
                       autocomplete="new-password"
                       placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-primary btn-block">Create account</button>
        </form>

        <footer class="card-footer">
            <span>Already registered?</span>
            <a href="login.php">Log in</a>
        </footer>
    </section>
</main>
</body>
</html>