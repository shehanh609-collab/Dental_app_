<?php
declare(strict_types=1);

// Application configuration
$CONFIG = [
    'DB_HOST' => '127.0.0.1',
    'DB_NAME' => 'dental_practice',
    'DB_USER' => 'root',
    'DB_PASS' => '',
    'APP_SECRET' => 'change_this_random_string',
    'BASE_URL' => 'http://localhost:8080',

    // Security Configuration (UK GDPR Article 32 - Security of Processing)
    'ENVIRONMENT' => 'development', // Set to 'production' in live environment
    'FORCE_HTTPS' => false, // Set to true in production to enforce HTTPS
];

// You can override these values with environment variables if desired
if (getenv('DB_HOST') !== false) {
    $CONFIG['DB_HOST'] = getenv('DB_HOST');
}
if (getenv('DB_NAME') !== false) {
    $CONFIG['DB_NAME'] = getenv('DB_NAME');
}
if (getenv('DB_USER') !== false) {
    $CONFIG['DB_USER'] = getenv('DB_USER');
}
if (getenv('DB_PASS') !== false) {
    $CONFIG['DB_PASS'] = getenv('DB_PASS');
}
