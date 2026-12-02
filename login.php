<?php
require __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$errors  = [];
$email   = '';
$success = flash('success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if (!csrf_valid($_POST['csrf'] ?? null)) {
        $errors['form'] = 'Your session expired. Please try again.';
    } else {
        if ($email === '') {
            $errors['email'] = 'Enter your email address.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Enter a valid email, like name@example.com.';
        }

        if ($password === '') {
            $errors['password'] = 'Enter your password.';
        }

        if (!$errors) {
            $user = find_user($email);
            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = ['name' => $user['name'], 'email' => $user['email']];

                // "Remember me": keep the session cookie for 30 days
                if ($remember) {
                    setcookie(session_name(), session_id(), [
                        'expires'  => time() + 60 * 60 * 24 * 30,
                        'path'     => '/',
                        'httponly' => true,
                        'samesite' => 'Lax',
                    ]);
                }

                flash('success', 'Welcome back, ' . $user['name'] . '. You are logged in.');
                redirect('dashboard.php');
            }
            // Flag both fields (red); the message shows under the password field
            $errors['email']    = '';
            $errors['password'] = 'Incorrect email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<!-- login v2: error state (Oh no! / pink fields / red ! icons), self-contained -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in (v2)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
:root {
    --text: #111111;
    --muted: #777777;
    --line: #dcdcdc;
    --btn: #2b2b2b;
    --shadow: rgba(0, 0, 0, 0.25);
    --danger: #b3261e;
    --danger-bg: #fdecea;
    --ok: #1d6b3a;
    --ok-bg: #e6f4ea;
}

* { box-sizing: border-box; margin: 0; }

body {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 1rem;
    font-family: 'Inter', 'Segoe UI', sans-serif;
    font-size: 14px;
    color: var(--text);
    /* top: pale cream-green → bottom: sage green */
    background: linear-gradient(180deg, #ebecdb 0%, #c3c9ad 55%, #8f9e7a 100%) no-repeat;
    background-attachment: fixed;
}

/* ---------- Card ---------- */
.login-card {
    width: 100%;
    max-width: 406px;
    min-height: 450px;
    background: #fff;
    padding: 3.25rem 2.9rem 2.5rem;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
}

h1 {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 2rem;
    line-height: 1.1;
    text-align: center;
}
.subtitle {
    font-family: 'Poppins', sans-serif;
    font-weight: 300;
    font-size: 1.25rem;
    color: var(--muted);
    text-align: center;
    margin-bottom: 2rem;
}

/* ---------- Fields ---------- */
.field { margin-bottom: 1.5rem; }

label { display: block; margin-bottom: .3rem; }

input[type="email"],
input[type="password"] {
    width: 100%;
    height: 32px;
    padding: 0 .75rem;
    font: inherit;
    color: var(--text);
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 8px;
    box-shadow: 10px 8px 4px var(--shadow);
}
input::placeholder { color: #8a8a8a; }

input:focus-visible,
.btn:focus-visible,
.switch a:focus-visible {
    outline: 2px solid #2b2b2b;
    outline-offset: 2px;
}

.error-text { font-family: 'Poppins', sans-serif; color: #a30000; font-size: .8rem; margin-top: .5rem; }
.error-text:empty { display: none; }

/* ---------- Remember me ---------- */
.remember {
    display: flex;
    align-items: center;
    gap: .4rem;
    margin: 1.6rem 0 2.2rem;
    cursor: pointer;
}
.remember input {
    appearance: none;
    -webkit-appearance: none;
    width: 14px;
    height: 14px;
    margin: 0 0 0 2px;
    border: 2px solid var(--text);
    border-radius: 2px;
    background: #fff;
    display: grid;
    place-content: center;
}
.remember input:checked::after {
    content: '';
    width: 6px;
    height: 6px;
    background: var(--text);
}
.remember input:focus-visible { outline: 2px solid #2b2b2b; outline-offset: 2px; }

/* ---------- Button ---------- */
.btn {
    display: block;
    width: 100%;
    height: 32px;
    font: inherit;
    color: #fff;
    background: var(--btn);
    border: 0;
    border-radius: 8px;
    cursor: pointer;
    box-shadow: 10px 8px 4px var(--shadow);
}
.btn:hover { background: #000; }

/* ---------- Alerts & link ---------- */
.alert {
    padding: .6rem .8rem;
    margin-bottom: 1.25rem;
    border-radius: 6px;
    font-size: .9rem;
}
.alert-error   { background: var(--danger-bg); color: var(--danger); border: 1px solid #f1b9b4; }
.alert-success { background: var(--ok-bg); color: var(--ok); border: 1px solid #b7dfc3; }

.switch { text-align: center; margin-top: 2.25rem; color: var(--muted); }
.switch a { color: var(--text); font-weight: 500; }

/* ---------- Error state: pink fields + red "!" icon ---------- */
.input-wrap { position: relative; }

.field.has-error input {
    background: #fbd3d0;
    border-color: #c0392b;
}
.field.has-error input::placeholder { color: #7a5a58; }

.field.has-error .input-wrap::before {
    content: '!';
    position: absolute;
    left: -28px;                 /* sits in the gap left of the input */
    top: 50%;
    transform: translateY(-50%);
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #b3261e;
    color: #fff;
    font-weight: 700;
    font-size: 12px;
    line-height: 1;
    display: grid;
    place-content: center;
}

@media (max-width: 440px) {
    .login-card { padding: 2.5rem 1.5rem 2rem; }
    input[type="email"], input[type="password"], .btn { box-shadow: 6px 5px 3px var(--shadow); }
}

    </style>
</head>
<body>
    <main class="login-card">
        <h1 id="page-title"><?= $errors ? 'Oh no!' : 'Welcome!' ?></h1>
        <p class="subtitle" id="page-subtitle"><?= $errors ? 'Try again!' : 'Log in below!' ?></p>

        <?php if ($success): ?>
            <div class="alert alert-success" role="status"><?= e($success) ?></div>
        <?php endif; ?>
        <?php if (isset($errors['form'])): ?>
            <div class="alert alert-error" role="alert"><?= e($errors['form']) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php" novalidate data-validate="login">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

            <div class="field <?= isset($errors['email']) ? 'has-error' : '' ?>">
                <label for="email">Email Address</label>
                <div class="input-wrap">
                    <input type="email" id="email" name="email" value="<?= e($email) ?>"
                           placeholder="example@gmail.com" autocomplete="email">
                </div>
                <p class="error-text" data-error-for="email"><?= e($errors['email'] ?? '') ?></p>
            </div>

            <div class="field <?= isset($errors['password']) ? 'has-error' : '' ?>">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <input type="password" id="password" name="password"
                           placeholder="Enter password here" autocomplete="current-password">
                </div>
                <p class="error-text" data-error-for="password"><?= e($errors['password'] ?? '') ?></p>
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                <span>Remember me</span>
            </label>

            <button type="submit" class="btn">Log in</button>
        </form>

        <p class="switch">Don’t have an account? <a href="register.php">Register</a></p>
    </main>
    <script>
(function () {
    'use strict';

    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    function setError(form, name, message) {
        var field = form.querySelector('[name="' + name + '"]');
        var text = form.querySelector('[data-error-for="' + name + '"]');
        if (!field || !text) return;
        field.closest('.field').classList.toggle('has-error', !!message);
        text.textContent = message || '';
    }

    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var type = form.dataset.validate;
            var valid = true;
            var val = function (n) { return form.elements[n] ? form.elements[n].value.trim() : ''; };
            var raw = function (n) { return form.elements[n] ? form.elements[n].value : ''; };

            function check(name, message) {
                setError(form, name, message);
                if (message) valid = false;
            }

            if (type === 'register') {
                check('name', val('name') === '' ? 'Enter your username.' :
                    (val('name').length < 2 ? 'Username must be at least 2 characters.' : ''));
            }

            check('email', val('email') === '' ? 'Enter your email address.' :
                (!emailPattern.test(val('email')) ? 'Enter a valid email, like name@example.com.' : ''));

            if (type === 'login') {
                check('password', raw('password') === '' ? 'Enter your password.' : '');
            } else {
                check('password', raw('password') === '' ? 'Enter a password.' :
                    (raw('password').length < 8 ? 'Password requires at least 8 characters' : ''));
                check('confirm', raw('confirm') === '' ? 'Re-enter your password.' :
                    (raw('confirm') !== raw('password') ? 'Password does not match' : ''));
            }

            if (!valid) {
                event.preventDefault();
                if (type === 'login') {
                    var t = document.getElementById('page-title');
                    var s = document.getElementById('page-subtitle');
                    if (t) t.textContent = 'Oh no!';
                    if (s) s.textContent = 'Try again!';
                }
                var first = form.querySelector('.has-error input');
                if (first) first.focus();
            }
        });
    });
})();

    </script>
</body>
</html>
