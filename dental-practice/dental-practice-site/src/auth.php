<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

/**
 * Return current logged-in user (from session) or null
 */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_staff(): bool
{
    $u = current_user();
    return !empty($u) && (isset($u['role']) && $u['role'] === 'staff' || !empty($u['is_staff']));
}

/**
 * Attempt to login. Returns [bool, string|null] - success and error message
 */
function login(PDO $pdo, string $email, string $password): array
{
    $sql = 'SELECT id, email, password_hash, first_name, last_name, role FROM users WHERE email = :email LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        return [false, 'Invalid email or password'];
    }

    if (!isset($user['password_hash']) || !password_verify($password, $user['password_hash'])) {
        return [false, 'Invalid email or password'];
    }

    // remove password_hash before storing in session
    unset($user['password_hash']);

    // Set is_staff based on role for backwards compatibility
    $user['is_staff'] = ($user['role'] === 'staff');

    session_regenerate_id(true);
    $_SESSION['user'] = $user;

    return [true, null];
}

/**
 * Register a new user. $d must include email, password, first_name, last_name, and optionally phone.
 * Returns [bool, string|null]
 */
function register_user(PDO $pdo, array $d): array
{
    $email = trim((string)($d['email'] ?? ''));
    $password = (string)($d['password'] ?? '');
    $first = trim((string)($d['first_name'] ?? ''));
    $last = trim((string)($d['last_name'] ?? ''));
    $phone = trim((string)($d['phone'] ?? ''));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return [false, 'Invalid email address'];
    }
    if (strlen($password) < 6) {
        return [false, 'Password must be at least 6 characters'];
    }
    if (empty($first)) {
        return [false, 'First name is required'];
    }

    // check for duplicate email
    $sql = 'SELECT id FROM users WHERE email = :email LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email]);
    if ($stmt->fetch()) {
        return [false, 'Email already registered'];
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $insert = 'INSERT INTO users (email, password_hash, first_name, last_name, phone, role, created_at) VALUES (:email, :password_hash, :first_name, :last_name, :phone, :role, NOW())';
    $stmt = $pdo->prepare($insert);
    $role = 'patient';

    try {
        $stmt->execute([
            ':email' => $email,
            ':password_hash' => $password_hash,
            ':first_name' => $first,
            ':last_name' => $last,
            ':phone' => $phone,
            ':role' => $role,
        ]);
    } catch (PDOException $e) {
        return [false, 'Database error: ' . $e->getMessage()];
    }

    return [true, null];
}
