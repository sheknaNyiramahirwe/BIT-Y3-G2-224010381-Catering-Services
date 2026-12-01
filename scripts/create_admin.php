<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$pdo = require __DIR__ . '/../app/config/database.php';

$lockName = 'catering_admin_init_' . substr(hash('sha256', (string) $pdo->query('SELECT DATABASE()')->fetchColumn()), 0, 20);
$lock = $pdo->prepare('SELECT GET_LOCK(?, 10)');
$lock->execute([$lockName]);
if ((int) $lock->fetchColumn() !== 1) {
    fwrite(STDERR, "Administrator setup is already running; try again later.\n");
    exit(1);
}

if ((int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn() > 0) {
    $release = $pdo->prepare('SELECT RELEASE_LOCK(?)');
    $release->execute([$lockName]);
    fwrite(STDERR, "An administrator already exists; no account was changed.\n");
    exit(1);
}

$username = trim((string) readline('Administrator username: '));
$email = trim((string) readline('Administrator email: '));
$password = (string) readline('Administrator password (input may be visible): ');
$confirmation = (string) readline('Confirm password: ');

if (strlen($username) < 3 || strlen($username) > 60 || !preg_match('/^[\p{L}\p{N}_.-]+$/u', $username)) {
    $release = $pdo->prepare('SELECT RELEASE_LOCK(?)');
    $release->execute([$lockName]);
    fwrite(STDERR, "Username must be 3–60 letters, numbers, dots, dashes, or underscores.\n");
    exit(1);
}
if (strlen($email) > 190 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $release = $pdo->prepare('SELECT RELEASE_LOCK(?)');
    $release->execute([$lockName]);
    fwrite(STDERR, "Enter a valid email address (maximum 190 characters).\n");
    exit(1);
}
if (strlen($password) < 12 || !hash_equals($password, $confirmation)) {
    $release = $pdo->prepare('SELECT RELEASE_LOCK(?)');
    $release->execute([$lockName]);
    fwrite(STDERR, "Passwords must match and contain at least 12 characters.\n");
    exit(1);
}

$duplicate = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ? OR email = ?');
$duplicate->execute([$username, $email]);
if ((int) $duplicate->fetchColumn() !== 0) {
    $release = $pdo->prepare('SELECT RELEASE_LOCK(?)');
    $release->execute([$lockName]);
    fwrite(STDERR, "That username or email is already in use.\n");
    exit(1);
}

$statement = $pdo->prepare(
    'INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)'
);
$statement->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), 'admin']);
$release = $pdo->prepare('SELECT RELEASE_LOCK(?)');
$release->execute([$lockName]);
fwrite(STDOUT, "Administrator account created.\n");
