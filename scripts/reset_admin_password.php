<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$pdo = require __DIR__ . '/../app/config/database.php';
$email = trim((string) readline('Existing administrator email: '));
$password = (string) readline('New password (input may be visible): ');
$confirmation = (string) readline('Confirm new password: ');

if (strlen($email) > 190 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    fwrite(STDERR, "Enter a valid email address.\n");
    exit(1);
}
if (strlen($password) < 12 || !hash_equals($password, $confirmation)) {
    fwrite(STDERR, "Passwords must match and contain at least 12 characters.\n");
    exit(1);
}

$lookup = $pdo->prepare('SELECT user_id FROM users WHERE email = ? AND role = ? LIMIT 1');
$lookup->execute([$email, 'admin']);
$userId = $lookup->fetchColumn();
if ($userId === false) {
    fwrite(STDERR, "No administrator account matches that email.\n");
    exit(1);
}

$update = $pdo->prepare('UPDATE users SET password_hash = ? WHERE user_id = ? AND role = ?');
$update->execute([password_hash($password, PASSWORD_DEFAULT), $userId, 'admin']);
if ($update->rowCount() !== 1) {
    fwrite(STDERR, "The password could not be updated. Please try again.\n");
    exit(1);
}

fwrite(STDOUT, "Administrator password updated. Sign in with the new password.\n");
