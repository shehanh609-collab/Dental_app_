<?php
declare(strict_types=1);

/**
 * Security Configuration & HTTPS Enforcement
 *
 * Implements security headers and HTTPS redirection for production
 * In compliance with UK GDPR Article 32 (Security of Processing)
 */

/**
 * Force HTTPS in production environments
 * Set FORCE_HTTPS=true in config.php for production
 */
function enforce_https(): void
{
    global $CONFIG;

    // Only enforce HTTPS in production
    $forceHttps = $CONFIG['FORCE_HTTPS'] ?? false;

    if ($forceHttps && empty($_SERVER['HTTPS']) || (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'off')) {
        $redirect = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        header('Location: ' . $redirect, true, 301);
        exit;
    }
}

/**
 * Set security headers for production
 */
function set_security_headers(): void
{
    global $CONFIG;

    // Only set strict headers in production
    $isProduction = $CONFIG['ENVIRONMENT'] ?? 'development';

    if ($isProduction === 'production') {
        // Prevent clickjacking
        header('X-Frame-Options: SAMEORIGIN');

        // Prevent MIME sniffing
        header('X-Content-Type-Options: nosniff');

        // XSS Protection
        header('X-XSS-Protection: 1; mode=block');

        // Referrer Policy
        header('Referrer-Policy: strict-origin-when-cross-origin');

        // Content Security Policy (basic - adjust as needed)
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:;");

        // Strict Transport Security (HSTS) - only for HTTPS
        if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
    }

    // Set these headers in all environments

    // Permissions Policy (formerly Feature Policy)
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

    // Prevent caching of sensitive pages
    $currentPage = $_GET['p'] ?? 'home';
    $sensitivePage = in_array($currentPage, [
        'login', 'register', 'book', 'my-appointments',
        'staff/dashboard', 'staff/patients', 'staff/appts-future', 'staff/appts-past'
    ]);

    if ($sensitivePage) {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');
    }
}

/**
 * Configure secure session settings
 * MUST be called BEFORE session_start()
 */
function configure_secure_session(): void
{
    global $CONFIG;

    $isProduction = $CONFIG['ENVIRONMENT'] ?? 'development';

    // In development, use simpler session config to avoid cookie issues
    if ($isProduction !== 'production') {
        // Development mode - simpler settings
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => false,
            'httponly' => true,
            'samesite' => 'Lax' // Lax instead of Strict for better compatibility
        ]);
        return;
    }

    // Production mode - strict security
    $sessionParams = [
        'lifetime' => 0, // Session cookie (deleted on browser close)
        'path' => '/',
        'domain' => '', // Current domain
        'secure' => true, // Only send over HTTPS in production
        'httponly' => true, // Prevent JavaScript access
        'samesite' => 'Strict' // CSRF protection
    ];

    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params($sessionParams);
    } else {
        // Fallback for PHP < 7.3
        session_set_cookie_params(
            $sessionParams['lifetime'],
            $sessionParams['path'],
            $sessionParams['domain'],
            $sessionParams['secure'],
            $sessionParams['httponly']
        );
    }
}

/**
 * Regenerate session ID periodically for security
 * MUST be called AFTER session_start()
 */
function regenerate_session_periodically(): void
{
    // Regenerate session ID periodically (every 30 minutes)
    if (!isset($_SESSION['last_regeneration'])) {
        $_SESSION['last_regeneration'] = time();
    } elseif (time() - $_SESSION['last_regeneration'] > 1800) {
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    }
}

// Apply security measures automatically when this file is included
// (Called from index.php after session_start())
if (session_status() === PHP_SESSION_ACTIVE) {
    // Note: Session cookie configuration must be set BEFORE session_start()
    // This is handled in config.php
}
