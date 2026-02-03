<?php
declare(strict_types=1);

// CSRF helper functions
function csrf_token(): string
{
    if (!isset($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32)); // 64 hex chars representing 32 bytes
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    $token = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
    return "<input type=\"hidden\" name=\"csrf_token\" value=\"{$token}\">";
}

function csrf_check(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $posted = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf'] ?? '';

        // Debug logging
        error_log("CSRF Check - Session ID: " . session_id());
        error_log("CSRF Check - Session Token: " . substr($sessionToken, 0, 20) . "...");
        error_log("CSRF Check - Posted Token: " . substr($posted, 0, 20) . "...");

        if (!is_string($posted) || empty($posted)) {
            error_log("CSRF Check Failed - No token in POST");
            http_response_code(400);
            echo '400 Bad Request - CSRF token missing from form';
            exit;
        }

        if (empty($sessionToken)) {
            error_log("CSRF Check Failed - No token in SESSION");
            http_response_code(400);
            echo '400 Bad Request - Session expired or invalid';
            exit;
        }

        if (!hash_equals($sessionToken, $posted)) {
            error_log("CSRF Check Failed - Token mismatch");
            http_response_code(400);
            echo '400 Bad Request - CSRF token mismatch';
            exit;
        }

        error_log("CSRF Check - PASSED");
    }
}
