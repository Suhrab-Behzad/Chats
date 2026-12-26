<?php
require_once __DIR__ . '/auth.php';

if (isLoggedIn()) {
    redirectHome();
}

$name = '';
$email = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');
    $nameLength = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);
    $passwordLength = function_exists('mb_strlen') ? mb_strlen($password, 'UTF-8') : strlen($password);

    if (!hasValidCsrfToken()) {
        $error = 'Your session expired. Please try again.';
    } elseif ($nameLength < 2 || $nameLength > 80) {
        $error = 'Your name must be between 2 and 80 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $error = 'Enter a valid email address.';
    } elseif ($passwordLength < 10 || strlen($password) > 72) {
        $error = 'Choose a password with at least 10 characters and no more than 72 bytes.';
    } elseif ($password !== $passwordConfirmation) {
        $error = 'Those passwords don’t match. Please try again.';
    } else {
        try {
            $database = authDatabase();
            $existingUser = $database->prepare('SELECT id FROM users WHERE email = :email');
            $existingUser->execute(['email' => $email]);

            if ($existingUser->fetch()) {
                $error = 'An account with that email already exists. Try logging in instead.';
            } else {
                $statement = $database->prepare(
                    'INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)'
                );
                $statement->execute([
                    'name' => $name,
                    'email' => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                ]);

                authenticateUser([
                    'id' => $database->lastInsertId(),
                    'name' => $name,
                ]);
                redirectHome();
            }
        } catch (PDOException | RuntimeException $exception) {
            error_log('Registration database error: ' . $exception->getMessage());
            $error = 'Account creation is temporarily unavailable. Please try again in a moment.';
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
    <title>Create an account — Northstar Studio</title>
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
                <section class="col-md-5 auth-visual" aria-label="Join Northstar">
                    <span class="eyebrow">A fresh start</span>
                    <div>
                        <h1>Make room for <span>good things.</span></h1>
                        <p>Create an account and let’s make something that matters.</p>
                    </div>
                </section>
                <section class="col-md-7 auth-form-panel" aria-labelledby="register-title">
                    <div class="auth-form-content">
                        <p class="text-uppercase fw-bold small text-secondary mb-2" style="letter-spacing:.12em">Join the studio</p>
                        <h2 id="register-title" class="mb-2">Create your account</h2>
                        <p class="auth-subtitle mb-4">It only takes a minute to get started.</p>
                        <?php if ($error !== ''): ?>
                            <div class="alert alert-danger auth-alert" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>
                        <form action="Register.php" method="post">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                            <div class="mb-3">
                                <label class="form-label auth-label" for="name">Your name</label>
                                <input class="form-control auth-input" id="name" name="name" type="text" autocomplete="name" minlength="2" maxlength="80" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" placeholder="Alex Morgan" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label auth-label" for="email">Email address</label>
                                <input class="form-control auth-input" id="email" name="email" type="email" autocomplete="email" maxlength="254" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" placeholder="you@example.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label auth-label" for="password">Password</label>
                                <input class="form-control auth-input" id="password" name="password" type="password" autocomplete="new-password" minlength="10" maxlength="72" aria-describedby="password-help" required>
                                <div class="form-text" id="password-help">Use at least 10 characters (maximum 72 bytes).</div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label auth-label" for="password_confirmation">Confirm password</label>
                                <input class="form-control auth-input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="10" maxlength="72" required>
                            </div>
                            <button class="btn auth-submit w-100" type="submit">Create account <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i></button>
                        </form>
                        <p class="auth-switch mt-4 mb-0 text-center">Already have an account? <a href="Login.php">Log in</a></p>
                        <p class="mt-4 mb-0 text-center"><a class="auth-back" href="Index.php">← Back to the studio</a></p>
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
