<?php
declare(strict_types=1);

// Load configuration and security first
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../security.php';

// Configure secure session cookies BEFORE starting session
configure_secure_session();

// Start session
session_start();

// Load CSRF helper
require_once __DIR__ . '/../csrf.php';

// Validate CSRF token
csrf_check();

$requestType = trim((string)($_POST['request_type'] ?? ''));
$fullName = trim((string)($_POST['full_name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$details = trim((string)($_POST['details'] ?? ''));
$identityConfirmed = !empty($_POST['identity_confirmed']);

// Validation
if (empty($requestType) || empty($fullName) || empty($email) || empty($details) || !$identityConfirmed) {
    $_SESSION['flash_error'] = 'All required fields must be completed';
    header('Location: ../../index.php?p=gdpr-request');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['flash_error'] = 'Invalid email address';
    header('Location: ../../index.php?p=gdpr-request');
    exit;
}

// In a production environment, this would:
// 1. Send email to Data Protection Officer
// 2. Create a ticket in a request management system
// 3. Log the request for compliance tracking

// For demonstration, we'll log to a file
$logEntry = [
    'timestamp' => date('Y-m-d H:i:s'),
    'type' => $requestType,
    'name' => $fullName,
    'email' => $email,
    'phone' => $phone,
    'details' => $details,
    'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown'
];

$logFile = __DIR__ . '/../../logs/gdpr-requests.log';
$logDir = dirname($logFile);

// Create logs directory if it doesn't exist
if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

// Append to log file
file_put_contents(
    $logFile,
    json_encode($logEntry, JSON_PRETTY_PRINT) . PHP_EOL . '---' . PHP_EOL,
    FILE_APPEND
);

// Send notification email (simulated)
// In production: mail($CONFIG['dpo_email'], "GDPR Request: $requestType", ...);

$_SESSION['flash_success'] = 'GDPR request submitted successfully! We will respond within 30 days.';
header('Location: ../../index.php?p=home');
exit;
