<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../security.php';

configure_secure_session();
session_start();
regenerate_session_periodically();

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../csrf.php';

csrf_check();

$first = trim((string)($_POST['first_name'] ?? ''));
$last = trim((string)($_POST['last_name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$password = (string)($_POST['password'] ?? '');

$pdo = getDB();
[$ok, $err] = register_user($pdo, [
    'email' => $email,
    'password' => $password,
    'first_name' => $first,
    'last_name' => $last,
    'phone' => $phone,
]);

if ($ok) {
    $_SESSION['flash_success'] = 'Account created successfully! Please login.';
    header('Location: ../../index.php?p=login');
    exit;
} else {
    $_SESSION['flash_error'] = $err;
    header('Location: ../../index.php?p=register');
    exit;
}
