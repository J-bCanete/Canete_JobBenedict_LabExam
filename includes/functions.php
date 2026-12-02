<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const USERS_FILE = __DIR__ . '/../data/users.json';

/** Escape output to prevent XSS. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Trim and strip control characters from raw input. */
function clean(string $value): string
{
    return trim(preg_replace('/[\x00-\x1F\x7F]/u', '', $value) ?? '');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_valid(?string $token): bool
{
    return is_string($token) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function load_users(): array
{
    if (!file_exists(USERS_FILE)) {
        return [];
    }
    $data = json_decode((string) file_get_contents(USERS_FILE), true);
    return is_array($data) ? $data : [];
}

function save_users(array $users): bool
{
    $dir = dirname(USERS_FILE);
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    return file_put_contents(USERS_FILE, json_encode($users, JSON_PRETTY_PRINT), LOCK_EX) !== false;
}

function find_user(string $email): ?array
{
    foreach (load_users() as $user) {
        if (strcasecmp($user['email'], $email) === 0) {
            return $user;
        }
    }
    return null;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

/** Returns a list of password problems (empty list = valid). */
function password_problems(string $password): array
{
    $problems = [];
    if (strlen($password) < 8)              $problems[] = 'at least 8 characters';
    if (!preg_match('/[A-Z]/', $password))  $problems[] = 'one uppercase letter';
    if (!preg_match('/[a-z]/', $password))  $problems[] = 'one lowercase letter';
    if (!preg_match('/\d/', $password))     $problems[] = 'one number';
    return $problems;
}
