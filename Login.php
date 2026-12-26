<?php
require_once __DIR__ . '/auth.php';

if (isLoggedIn()) {
    redirectHome();
}

$email = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if (!hasValidCsrfToken()) {
        $error = 'Your session expired. Please try again.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254 || $password === '') {
        $error = 'Enter a valid email address and password.';
    } else {
        try {
            $statement = authDatabase()->prepare('SELECT id, name, email, password_hash FROM users WHERE email = :email');
            $statement->execute(['email' => $email]);
            $user = $statement->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                    $update = authDatabase()->prepare('UPDATE users SET password_hash = :password_hash WHERE id = :id');
                    $update->execute([
                        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                        'id' => $user['id'],
                    ]);
                }
                authenticateUser($user);
                redirectHome();
            }

            $error = 'We couldn’t sign you in with those details. Check your email and password, or create an account.';
        } catch (PDOException | RuntimeException $exception) {
            error_log('Login database error: ' . $exception->getMessage());
            $error = 'Sign-in is temporarily unavailable. Please try again in a moment.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#171815">
    <title>Log in — Northstar Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="auth.css" rel="stylesheet">
</head>
<body>
    <header class="auth-topbar">
        <div class="container d-flex align-items-center justify-content-between py-3">
            <a class="auth-brand" href="Index.php"><span class="auth-brand-mark">✳</span> northstar<span class="fw-normal">.</span></a>
            <a class="auth-home-link" href="Index.php"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back to home</a>
        </div>
    </header>
    <main class="auth-main">
        <div class="container">
            <div class="auth-layout row g-0">
                <section class="col-md-5 auth-visual" aria-label="Welcome to Northstar">
                    <span class="eyebrow">Good to have you back</span>
                    <div>
                        <h1>Your next good thing <span>starts here.</span></h1>
                        <p>Sign in to pick up where you left off with Northstar.</p>
                    </div>
                </section>
                <section class="col-md-7 auth-form-panel" aria-labelledby="login-title">
                    <div class="auth-form-content">
                        <p class="text-uppercase fw-bold small text-secondary mb-2" style="letter-spacing:.12em">Welcome back</p>
                        <h2 id="login-title" class="mb-2">Log in to your account</h2>
                        <p class="auth-subtitle mb-4">Enter your email and password to continue.</p>
                        <?php if ($error !== ''): ?>
                            <div class="alert alert-danger auth-alert" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>
                        <form action="Login.php" method="post">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                            <div class="mb-3">
                                <label class="form-label auth-label" for="email">Email address</label>
                                <input class="form-control auth-input" id="email" name="email" type="email" autocomplete="email" maxlength="254" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" placeholder="you@example.com" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label auth-label" for="password">Password</label>
                                <input class="form-control auth-input" id="password" name="password" type="password" autocomplete="current-password" required>
                            </div>
                            <button class="btn auth-submit w-100" type="submit">Log in <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></button>
                        </form>
                        <p class="auth-switch mt-4 mb-0 text-center">New to Northstar? <a href="Register.php">Create an account</a></p>
                        <p class="mt-4 mb-0 text-center"><a class="auth-back" href="Index.php">← Back to the studio</a></p>
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
