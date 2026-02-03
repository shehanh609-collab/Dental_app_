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
require_once __DIR__ . '/../middleware.php';

requireAuth();
csrf_check();

$dentist_id = (int)($_POST['dentist_id'] ?? 0);
$dt_raw = (string)($_POST['dt'] ?? '');
$reason = trim((string)($_POST['reason'] ?? ''));

try {
    $dt = new DateTimeImmutable($dt_raw);
} catch (Exception $e) {
    $_SESSION['flash_error'] = 'Invalid date/time';
    header('Location: ../../index.php?p=book');
    exit;
}

if ($dt <= new DateTimeImmutable('now')) {
    $_SESSION['flash_error'] = 'Appointment must be in the future';
    header('Location: ../../index.php?p=book');
    exit;
}

$pdo = getDB();
$stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE dentist_id = :did AND appt_datetime = :dt AND status = 'booked'");
$stmt->execute([':did' => $dentist_id, ':dt' => $dt->format('Y-m-d H:i:s')]);
$taken = (int)$stmt->fetchColumn();

if ($taken > 0) {
    $_SESSION['flash_error'] = 'Selected slot is already taken';
    header('Location: ../../index.php?p=book');
    exit;
}

$insert = $pdo->prepare('INSERT INTO appointments (dentist_id, patient_id, appt_datetime, reason, status, created_at) VALUES (:did, :pid, :dt, :reason, :status, NOW())');
$user = $_SESSION['user'];
$insert->execute([
    ':did' => $dentist_id,
    ':pid' => $user['id'],
    ':dt' => $dt->format('Y-m-d H:i:s'),
    ':reason' => $reason,
    ':status' => 'booked',
]);

$_SESSION['flash_success'] = 'Appointment booked successfully!';
header('Location: ../../index.php?p=my-appointments');
exit;
