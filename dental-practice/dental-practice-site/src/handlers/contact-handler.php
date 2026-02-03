<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../security.php';

configure_secure_session();
session_start();
regenerate_session_periodically();

require_once __DIR__ . '/../csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../index.php?p=contact');
    exit;
}

// Verify CSRF token
if (!csrf_check()) {
    $_SESSION['flash_error'] = 'Invalid security token. Please try again.';
    header('Location: ../../index.php?p=contact');
    exit;
}

// Get and sanitize form data
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Basic validation
$errors = [];

if (empty($name)) {
    $errors[] = 'Name is required.';
}

if (empty($email)) {
    $errors[] = 'Email is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if (empty($subject)) {
    $errors[] = 'Subject is required.';
}

if (empty($message)) {
    $errors[] = 'Message is required.';
}

// If there are errors, redirect back with error messages
if (!empty($errors)) {
    $_SESSION['flash_error'] = implode(' ', $errors);
    header('Location: ../../index.php?p=contact');
    exit;
}

// In a real application, you would:
// 1. Save the message to a database
// 2. Send an email to the clinic
// 3. Send a confirmation email to the user

// For now, we'll just show a success message
$_SESSION['flash_success'] = 'Thank you for your message! We will get back to you soon.';
header('Location: ../../index.php?p=contact');
exit;
