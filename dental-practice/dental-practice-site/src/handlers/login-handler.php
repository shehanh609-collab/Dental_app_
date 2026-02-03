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

$email = trim((string)($_POST['email'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$roleWant = (string)($_POST['role'] ?? 'patient');

$pdo = getDB();
[$ok, $err] = login($pdo, $email, $password);

if (!$ok) {
    $_SESSION['flash_error'] = $err ?? 'Login failed';
    header('Location: ../../index.php?p=login');
    exit;
}

$user = $_SESSION['user'] ?? null;

// if user requested staff role but account isn't staff, logout & error
if ($roleWant === 'staff' && empty($user['is_staff']) && (!isset($user['role']) || $user['role'] !== 'staff')) {
    session_unset();
    session_destroy();
    session_start();
    $_SESSION['flash_error'] = 'Insufficient permissions for staff access';
    header('Location: ../../index.php?p=login');
    exit;
}

$_SESSION['flash_success'] = 'Logged in successfully';

// Check if user is actually staff (regardless of what role they requested)
$isStaff = !empty($user['is_staff']) || (!empty($user['role']) && $user['role'] === 'staff');

if ($isStaff) {
    // Staff users always go to dashboard
    header('Location: ../../index.php?p=staff/dashboard');
} else {
    // Regular patients go to home
    header('Location: ../../index.php?p=home');
}
exit;
