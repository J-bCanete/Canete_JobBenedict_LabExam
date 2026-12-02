<?php
require __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$errors = [];
$name   = '';
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = clean($_POST['name'] ?? '');
    $email    = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $errors['form'] = 'Your session expired. Please try again.';
    } else {
        // Username
        if ($name === '') {
            $errors['name'] = 'Enter your username.';
        } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 50) {
            $errors['name'] = 'Username must be 2 to 50 characters.';
        } elseif (!preg_match("/^[\p{L}\p{N}][\p{L}\p{N} ._'-]*$/u", $name)) {
            $errors['name'] = 'Use letters, numbers, spaces, or . _ - only.';
        }

        // Email
        if ($email === '') {
            $errors['email'] = 'Enter your email address.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email, like name@example.com.';
        } elseif (find_user($email)) {
            $errors['email'] = 'That email already has an account. Try logging in.';
        }

        // Password
        if ($password === '') {
            $errors['password'] = 'Enter a password.';
        } elseif (strlen($password) < 8) {
            $errors['password'] = 'Password requires at least 8 characters';
        }

        // Confirmation
        if ($confirm === '') {
            $errors['confirm'] = 'Re-enter your password.';
        } elseif ($password !== $confirm) {
            $errors['confirm'] = 'Password does not match';
        }

        if (!$errors) {
            $users   = load_users();
            $users[] = [
                'id'         => bin2hex(random_bytes(8)),
                'name'       => $name,
                'email'      => $email,
                'password'   => password_hash($password, PASSWORD_DEFAULT),
                'created_at' => date('c'),
            ];

            if (save_users($users)) {
                flash('success', 'Account created. Log in with your new details.');
                redirect('login.php');
            }
            $errors['form'] = 'We couldn’t save your account. Check that the data folder is writable.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign up</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/register.css">
</head>
<body>
    <main class="register-card">
        <h1>Greetings!</h1>
        <p class="subtitle">Sign up below!</p>

        <?php if (isset($errors['form'])): ?>
            <div class="alert alert-error" role="alert"><?= e($errors['form']) ?></div>
        <?php endif; ?>

        <form method="post" action="register.php" novalidate data-validate="register">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

            <div class="field <?= isset($errors['name']) ? 'has-error' : '' ?>">
                <label for="name">Username</label>
                <input type="text" id="name" name="name" value="<?= e($name) ?>"
                       placeholder="John Doe" autocomplete="username">
                <p class="error-text" data-error-for="name"><?= e($errors['name'] ?? '') ?></p>
            </div>

            <div class="field <?= isset($errors['email']) ? 'has-error' : '' ?>">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>"
                       placeholder="example@gmail.com" autocomplete="email">
                <p class="error-text" data-error-for="email"><?= e($errors['email'] ?? '') ?></p>
            </div>

            <div class="field <?= isset($errors['password']) ? 'has-error' : '' ?>">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="At least 8 characters" autocomplete="new-password">
                <p class="error-text" data-error-for="password"><?= e($errors['password'] ?? '') ?></p>
            </div>

            <div class="field <?= isset($errors['confirm']) ? 'has-error' : '' ?>">
                <label for="confirm">Confirm Password</label>
                <input type="password" id="confirm" name="confirm"
                       placeholder="Re-enter password" autocomplete="new-password">
                <p class="error-text" data-error-for="confirm"><?= e($errors['confirm'] ?? '') ?></p>
            </div>

            <button type="submit" class="btn">Sign Up</button>
        </form>

        <p class="switch">Already have an account? <a href="login.php">Log in</a></p>
    </main>
    <script src="assets/js/app.js"></script>
</body>
</html>
