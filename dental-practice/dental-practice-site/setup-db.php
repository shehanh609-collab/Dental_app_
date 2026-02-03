<?php
/**
 * Database Setup Script
 * Run this file once to create the database and tables
 * Access via: http://localhost:8080/setup-db.php
 */

declare(strict_types=1);

// Database configuration
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$dbname = 'dental_practice';

echo "<!DOCTYPE html><html><head><title>Database Setup</title>";
echo "<style>body{font-family:sans-serif;max-width:800px;margin:50px auto;padding:20px;}";
echo ".success{color:green;padding:10px;background:#e8f5e9;border-radius:5px;margin:10px 0;}";
echo ".error{color:red;padding:10px;background:#ffebee;border-radius:5px;margin:10px 0;}";
echo ".info{color:#0066cc;padding:10px;background:#e3f2fd;border-radius:5px;margin:10px 0;}";
echo "h1{color:#1e3a8a;}pre{background:#f5f5f5;padding:10px;border-radius:5px;}</style></head><body>";

echo "<h1>Dental Practice Database Setup</h1>";

try {
    // Step 1: Connect without database and create it
    echo "<div class='info'>Step 1: Connecting to MySQL server...</div>";
    $pdo = new PDO("mysql:host={$host}", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<div class='success'>✓ Connected to MySQL server</div>";

    // Step 2: Create database
    echo "<div class='info'>Step 2: Creating database '{$dbname}'...</div>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS {$dbname} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<div class='success'>✓ Database created successfully</div>";

    // Step 3: Use the database
    $pdo->exec("USE {$dbname}");

    // Step 4: Drop existing tables
    echo "<div class='info'>Step 3: Dropping existing tables (if any)...</div>";
    $pdo->exec("DROP TABLE IF EXISTS appointments");
    $pdo->exec("DROP TABLE IF EXISTS dentists");
    $pdo->exec("DROP TABLE IF EXISTS users");
    echo "<div class='success'>✓ Old tables dropped</div>";

    // Step 5: Create users table
    echo "<div class='info'>Step 4: Creating users table...</div>";
    $pdo->exec("
        CREATE TABLE users (
          id INT AUTO_INCREMENT PRIMARY KEY,
          role ENUM('patient','staff') NOT NULL DEFAULT 'patient',
          first_name VARCHAR(100) NOT NULL,
          last_name VARCHAR(100) NOT NULL,
          email VARCHAR(255) NOT NULL UNIQUE,
          phone VARCHAR(30) DEFAULT NULL,
          password_hash VARCHAR(255) NOT NULL,
          created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        )
    ");
    echo "<div class='success'>✓ Users table created</div>";

    // Step 6: Create dentists table
    echo "<div class='info'>Step 5: Creating dentists table...</div>";
    $pdo->exec("
        CREATE TABLE dentists (
          id INT AUTO_INCREMENT PRIMARY KEY,
          first_name VARCHAR(100) NOT NULL,
          last_name VARCHAR(100) NOT NULL,
          full_name VARCHAR(200) NOT NULL,
          specialty VARCHAR(150) DEFAULT NULL,
          active TINYINT(1) NOT NULL DEFAULT 1
        )
    ");
    echo "<div class='success'>✓ Dentists table created</div>";

    // Step 7: Create appointments table
    echo "<div class='info'>Step 6: Creating appointments table...</div>";
    $pdo->exec("
        CREATE TABLE appointments (
          id INT AUTO_INCREMENT PRIMARY KEY,
          patient_id INT NOT NULL,
          dentist_id INT NOT NULL,
          appt_datetime DATETIME NOT NULL,
          reason VARCHAR(255) DEFAULT NULL,
          status ENUM('booked','completed','cancelled') NOT NULL DEFAULT 'booked',
          created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
          CONSTRAINT fk_appt_patient FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
          CONSTRAINT fk_appt_dentist FOREIGN KEY (dentist_id) REFERENCES dentists(id) ON DELETE CASCADE
        )
    ");
    echo "<div class='success'>✓ Appointments table created</div>";

    // Step 8: Create indexes
    echo "<div class='info'>Step 7: Creating indexes...</div>";
    $pdo->exec("CREATE INDEX idx_appt_datetime ON appointments(appt_datetime)");
    $pdo->exec("CREATE INDEX idx_appt_patient ON appointments(patient_id)");
    $pdo->exec("CREATE INDEX idx_appt_dentist ON appointments(dentist_id)");
    $pdo->exec("CREATE UNIQUE INDEX uq_dentist_datetime ON appointments(dentist_id, appt_datetime)");
    echo "<div class='success'>✓ Indexes created</div>";

    // Step 9: Seed dentists
    echo "<div class='info'>Step 8: Adding sample dentists...</div>";
    $pdo->exec("
        INSERT INTO dentists (first_name, last_name, full_name, specialty, active) VALUES
          ('Alice', 'Smith', 'Dr. Alice Smith', 'General & Cosmetic Dentistry', 1),
          ('Brian', 'Lee', 'Dr. Brian Lee', 'Orthodontics', 1),
          ('Emma', 'Johnson', 'Dr. Emma Johnson', 'Pediatric Dentistry', 1)
    ");
    echo "<div class='success'>✓ Sample dentists added</div>";

    // Step 10: Seed staff user
    echo "<div class='info'>Step 9: Creating staff user...</div>";
    $staffPasswordHash = password_hash('staff123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("
        INSERT INTO users (role, first_name, last_name, email, phone, password_hash) VALUES
          ('staff', 'Admin', 'User', 'staff@dentalpractice.com', '+94112720505', ?)
    ");
    $stmt->execute([$staffPasswordHash]);
    echo "<div class='success'>✓ Staff user created (Email: staff@dentalpractice.com, Password: staff123)</div>";

    echo "<h2 style='color:green;'>✓ Database Setup Complete!</h2>";
    echo "<div class='success'>";
    echo "<strong>Next steps:</strong><br>";
    echo "1. Go to <a href='?p=register'>Register Page</a> to create a patient account<br>";
    echo "2. Or login as staff: <a href='?p=login'>Login Page</a> (Email: staff@dentalpractice.com, Password: staff123)<br>";
    echo "3. You can now delete this setup-db.php file for security<br>";
    echo "</div>";

    // Show table summary
    echo "<h3>Database Summary:</h3>";
    echo "<pre>";
    echo "Database: {$dbname}\n";
    echo "Tables created:\n";
    echo "  - users (for patients and staff)\n";
    echo "  - dentists (3 sample dentists added)\n";
    echo "  - appointments (ready for bookings)\n";
    echo "\nDefault staff account:\n";
    echo "  Email: staff@dentalpractice.com\n";
    echo "  Password: staff123\n";
    echo "</pre>";

} catch (PDOException $e) {
    echo "<div class='error'>";
    echo "<strong>Error during setup:</strong><br>";
    echo htmlspecialchars($e->getMessage());
    echo "</div>";
    echo "<div class='info'>";
    echo "<strong>Troubleshooting:</strong><br>";
    echo "1. Make sure XAMPP MySQL is running<br>";
    echo "2. Check that MySQL username is 'root' with no password<br>";
    echo "3. Verify MySQL is running on localhost:3306<br>";
    echo "</div>";
}

echo "</body></html>";
