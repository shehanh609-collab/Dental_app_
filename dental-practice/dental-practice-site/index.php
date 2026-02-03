<?php
declare(strict_types=1);

// Load configuration and security first
require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/security.php';

// Enforce HTTPS in production (UK GDPR Article 32 - Security of Processing)
enforce_https();

// Configure secure session cookies BEFORE starting session
configure_secure_session();

// Start session
session_start();

// Regenerate session ID periodically (AFTER session start)
regenerate_session_periodically();

// Set security headers (after session start)
set_security_headers();

// Load remaining core helpers
require_once __DIR__ . '/src/db.php';
require_once __DIR__ . '/src/auth.php';
require_once __DIR__ . '/src/middleware.php';
require_once __DIR__ . '/src/csrf.php';

$page = isset($_GET['p']) && is_string($_GET['p']) && $_GET['p'] !== '' ? preg_replace('#[^a-zA-Z0-9_\-/]#', '', $_GET['p']) : 'home';

// Handle logout before any output
if ($page === 'logout') {
    session_unset();
    session_destroy();
    session_start();
    $_SESSION['flash_success'] = 'You have been logged out successfully.';
    header('Location: index.php?p=home');
    exit;
}

// Define pages that require authentication
$protectedPages = [
    'book',
    'my-appointments',
    'staff/dashboard',
    'staff/patients',
    'staff/appts-future',
    'staff/appts-past'
];

// Check authentication BEFORE any output
if (in_array($page, $protectedPages)) {
    // Check if page is a staff page
    if (strpos($page, 'staff/') === 0) {
        requireStaff(); // Will redirect if not staff, before any HTML output
    } else {
        requireAuth(); // Will redirect if not logged in, before any HTML output
    }
}

$header = __DIR__ . '/views/partials/header.php';
$footer = __DIR__ . '/views/partials/footer.php';
$viewPath = __DIR__ . '/views/' . $page . '.php';

// include header
if (file_exists($header)) {
    include $header;
}

// include requested view if exists, otherwise 404 view or message
if (file_exists($viewPath)) {
    include $viewPath;
} else {
    http_response_code(404);
    $notFound = __DIR__ . '/views/404.php';
    if (file_exists($notFound)) {
        include $notFound;
    } else {
        echo "<h1>404 Not Found</h1><p>Page '" . htmlspecialchars($page, ENT_QUOTES, 'UTF-8') . "' not found.</p>";
    }
}

// include footer
if (file_exists($footer)) {
    include $footer;
}

// end
