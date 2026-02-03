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

$id = (int)($_POST['id'] ?? 0);
$user = $_SESSION['user'];

$pdo = getDB();
$update = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = :id AND patient_id = :pid AND appt_datetime >= NOW()");
$update->execute([':id' => $id, ':pid' => $user['id']]);

if ($update->rowCount() > 0) {
    $_SESSION['flash_success'] = 'Appointment cancelled successfully';
} else {
    $_SESSION['flash_error'] = 'Could not cancel appointment';
}

header('Location: ../../index.php?p=my-appointments');
exit;
