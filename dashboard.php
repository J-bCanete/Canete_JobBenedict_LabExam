<?php
require __DIR__ . '/includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

flash('success'); // clear the "welcome back" message so it doesn't linger
?>
<!DOCTYPE html>
<!-- dashboard v2: self-contained -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Logged in (v2)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
* { box-sizing: border-box; margin: 0; }

body {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 1rem;
    font-family: 'Inter', 'Segoe UI', sans-serif;
    color: #111;
    /* top: sage green → bottom: pale cream-green */
    background: linear-gradient(180deg, #9eaa86 0%, #c3c9ad 50%, #ebecdb 100%) no-repeat;
    background-attachment: fixed;
}

.dash-card {
    width: 100%;
    max-width: 406px;
    min-height: 450px;
    background: #fff;
    padding: 2.5rem 2.9rem;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
    display: flex;
    flex-direction: column;
    justify-content: center;     /* content sits in the middle of the card */
    text-align: center;
}

h1 {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    font-size: 2rem;
    line-height: 1.35;
}

.subtitle {
    font-family: 'Poppins', sans-serif;
    font-weight: 300;
    font-size: 1.25rem;
    line-height: 1.35;
    color: #777;
    margin: .25rem 0 2.5rem;
}

.btn {
    display: block;
    width: 100%;
    height: 32px;
    line-height: 32px;
    font-size: .9rem;
    color: #fff;
    text-decoration: none;
    background: #2b2b2b;
    border-radius: 8px;
    box-shadow: 10px 8px 4px rgba(0, 0, 0, 0.25);
}
.btn:hover { background: #000; }
.btn:focus-visible { outline: 2px solid #2b2b2b; outline-offset: 2px; }

@media (max-width: 440px) {
    .dash-card { padding: 2rem 1.5rem; }
    h1 { font-size: 1.6rem; }
    .subtitle { font-size: 1.05rem; }
    .btn { box-shadow: 6px 5px 3px rgba(0, 0, 0, 0.25); }
}

    </style>
</head>
<body>
    <main class="dash-card">
        <h1>Account successfully logged in!</h1>
        <p class="subtitle">Log out below to try logging back in again!</p>
        <a class="btn" href="logout.php">Log out</a>
    </main>
</body>
</html>
