<?php
require 'session.php';
require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    if (
        !isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = 'Invalid request. Please try again.';
    } else {
 
        unset($_SESSION['csrf_token']);

        $email    = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (!$email || $password === '') {

            $error = 'Invalid email or password.';
        } else {
           
            $stmt = $pdo->prepare('SELECT id, password FROM users WHERE email = :email');
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];

                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        }
    }
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

$signupSuccess = isset($_GET['signup']) && $_GET['signup'] === 'success';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <div class="top-links">
        <span>New here? <a href="signup.php">Create account</a></span>
    </div>

    <section class="card">
        <header class="card-header">
            <div class="stack">
                <div class="tag">
                    <span class="tag-dot"></span>
                    <span>Secure Login</span>
                </div>
                <h1 class="card-title">Welcome back</h1>
                <p class="card-subtitle">Sign in to access your dashboard.</p>
            </div>
        </header>

        <?php if ($signupSuccess): ?>
            <div class="alert alert-success">
                Account created successfully. You can log in now.
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php" novalidate>
            <input type="hidden"
                   name="csrf_token"
                   value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">

            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email"
                       id="email"
                       name="email"
                       autocomplete="email"
                       required
                       placeholder="you@example.com">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password"
                       id="password"
                       name="password"
                       autocomplete="current-password"
                       required
                       placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-primary btn-block">Sign in</button>
        </form>

        <footer class="card-footer">
            <span>Don't have an account?</span>
            <a href="signup.php">Sign up</a>
        </footer>
    </section>
</main>
</body>
</html>