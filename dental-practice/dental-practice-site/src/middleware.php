<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * requireAuth - ensure user is logged in, otherwise redirect to login page
 */
function requireAuth(): void
{
    if (empty($_SESSION['user'] ?? null)) {
        $base = $CONFIG['BASE_URL'] ?? '/';
        header('Location: ' . rtrim($base, '/') . '/?p=login');
        exit;
    }
}

/**
 * requireStaff - ensure logged in user has staff flag, otherwise 403
 */
function requireStaff(): void
{
    $user = $_SESSION['user'] ?? null;
    if (empty($user) || empty($user['is_staff'] ?? false)) {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1><p>Staff access required.</p>';
        exit;
    }
}
