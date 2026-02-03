<?php
declare(strict_types=1);

// Add Sample Data to Database
require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/db.php';

$pdo = getDB();

echo "<!DOCTYPE html><html><head><title>Add Sample Data</title>";
echo "<style>
    body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
    .success { background: #d1fae5; color: #065f46; padding: 10px; margin: 10px 0; border-radius: 5px; }
    .error { background: #fee2e2; color: #991b1b; padding: 10px; margin: 10px 0; border-radius: 5px; }
    .info { background: #dbeafe; color: #1e40af; padding: 10px; margin: 10px 0; border-radius: 5px; }
    h1 { color: #1f2937; }
    h2 { color: #4a90a4; margin-top: 30px; }
</style></head><body>";

echo "<h1>Adding Sample Data to Database</h1>";

try {
    // Step 1: Add 5 Patients
    echo "<h2>Adding 5 Patients...</h2>";

    $patients = [
        ['first_name' => 'Alice', 'last_name' => 'Johnson', 'email' => 'alice.johnson@example.com', 'phone' => '+94 11 555 0101', 'password' => 'password123'],
        ['first_name' => 'Bob', 'last_name' => 'Smith', 'email' => 'bob.smith@example.com', 'phone' => '+94 11 555 0102', 'password' => 'password123'],
        ['first_name' => 'Charlie', 'last_name' => 'Brown', 'email' => 'charlie.brown@example.com', 'phone' => '+94 11 555 0103', 'password' => 'password123'],
        ['first_name' => 'Diana', 'last_name' => 'Prince', 'email' => 'diana.prince@example.com', 'phone' => '+94 11 555 0104', 'password' => 'password123'],
        ['first_name' => 'Eve', 'last_name' => 'Adams', 'email' => 'eve.adams@example.com', 'phone' => '+94 11 555 0105', 'password' => 'password123']
    ];

    $patientIds = [];

    foreach ($patients as $patient) {
        // Check if patient already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute([':email' => $patient['email']]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            echo "<div class='info'> Patient {$patient['first_name']} {$patient['last_name']} already exists (ID: {$existing['id']})</div>";
            $patientIds[] = $existing['id'];
        } else {
            $passwordHash = password_hash($patient['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users (role, first_name, last_name, email, phone, password_hash, created_at)
                VALUES ('patient', :first_name, :last_name, :email, :phone, :password_hash, NOW())
            ");
            $stmt->execute([
                ':first_name' => $patient['first_name'],
                ':last_name' => $patient['last_name'],
                ':email' => $patient['email'],
                ':phone' => $patient['phone'],
                ':password_hash' => $passwordHash
            ]);
            $patientIds[] = $pdo->lastInsertId();
            echo "<div class='success'> Added patient: {$patient['first_name']} {$patient['last_name']} (Email: {$patient['email']}, Password: {$patient['password']})</div>";
        }
    }

    // Step 2: Get dentist IDs
    echo "<h2>Fetching Dentists...</h2>";
    $stmt = $pdo->query("SELECT id, first_name, last_name FROM dentists LIMIT 3");
    $dentists = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($dentists)) {
        throw new Exception("No dentists found in database. Please run setup-db.php first.");
    }

    echo "<div class='info'>Found " . count($dentists) . " dentist(s)</div>";
    foreach ($dentists as $dentist) {
        echo "<div class='info'>- Dr. {$dentist['first_name']} {$dentist['last_name']} (ID: {$dentist['id']})</div>";
    }

    // Step 3: Add 3 Future Appointments
    echo "<h2>Adding 3 Future Appointments...</h2>";

    $futureAppointments = [
        [
            'patient_id' => $patientIds[0],
            'dentist_id' => $dentists[0]['id'],
            'appt_datetime' => date('Y-m-d H:i:s', strtotime('+2 days 10:00')),
            'reason' => 'Routine Check-up',
            'status' => 'booked'
        ],
        [
            'patient_id' => $patientIds[1],
            'dentist_id' => $dentists[1 % count($dentists)]['id'],
            'appt_datetime' => date('Y-m-d H:i:s', strtotime('+5 days 14:00')),
            'reason' => 'Teeth Cleaning',
            'status' => 'booked'
        ],
        [
            'patient_id' => $patientIds[2],
            'dentist_id' => $dentists[2 % count($dentists)]['id'],
            'appt_datetime' => date('Y-m-d H:i:s', strtotime('+7 days 09:00')),
            'reason' => 'Dental Filling',
            'status' => 'booked'
        ]
    ];

    foreach ($futureAppointments as $appt) {
        $stmt = $pdo->prepare("
            INSERT INTO appointments (patient_id, dentist_id, appt_datetime, reason, status, created_at)
            VALUES (:patient_id, :dentist_id, :appt_datetime, :reason, :status, NOW())
        ");
        $stmt->execute([
            ':patient_id' => $appt['patient_id'],
            ':dentist_id' => $appt['dentist_id'],
            ':appt_datetime' => $appt['appt_datetime'],
            ':reason' => $appt['reason'],
            ':status' => $appt['status']
        ]);

        // Get patient name
        $patientIndex = array_search($appt['patient_id'], $patientIds);
        $patientName = $patients[$patientIndex]['first_name'] . ' ' . $patients[$patientIndex]['last_name'];

        // Get dentist name
        $dentistName = '';
        foreach ($dentists as $d) {
            if ($d['id'] == $appt['dentist_id']) {
                $dentistName = 'Dr. ' . $d['first_name'] . ' ' . $d['last_name'];
                break;
            }
        }

        echo "<div class='success'> Added future appointment: {$patientName} with {$dentistName} on " . date('F j, Y \a\t g:i A', strtotime($appt['appt_datetime'])) . " ({$appt['reason']})</div>";
    }

    // Step 4: Add 2 Past Appointments
    echo "<h2>Adding 2 Past Appointments...</h2>";

    $pastAppointments = [
        [
            'patient_id' => $patientIds[3],
            'dentist_id' => $dentists[0]['id'],
            'appt_datetime' => date('Y-m-d H:i:s', strtotime('-10 days 11:00')),
            'reason' => 'Root Canal Treatment',
            'status' => 'completed'
        ],
        [
            'patient_id' => $patientIds[4],
            'dentist_id' => $dentists[1 % count($dentists)]['id'],
            'appt_datetime' => date('Y-m-d H:i:s', strtotime('-3 days 15:30')),
            'reason' => 'Tooth Extraction',
            'status' => 'completed'
        ]
    ];

    foreach ($pastAppointments as $appt) {
        $stmt = $pdo->prepare("
            INSERT INTO appointments (patient_id, dentist_id, appt_datetime, reason, status, created_at)
            VALUES (:patient_id, :dentist_id, :appt_datetime, :reason, :status, NOW())
        ");
        $stmt->execute([
            ':patient_id' => $appt['patient_id'],
            ':dentist_id' => $appt['dentist_id'],
            ':appt_datetime' => $appt['appt_datetime'],
            ':reason' => $appt['reason'],
            ':status' => $appt['status']
        ]);

        // Get patient name
        $patientIndex = array_search($appt['patient_id'], $patientIds);
        $patientName = $patients[$patientIndex]['first_name'] . ' ' . $patients[$patientIndex]['last_name'];

        // Get dentist name
        $dentistName = '';
        foreach ($dentists as $d) {
            if ($d['id'] == $appt['dentist_id']) {
                $dentistName = 'Dr. ' . $d['first_name'] . ' ' . $d['last_name'];
                break;
            }
        }

        echo "<div class='success'> Added past appointment: {$patientName} with {$dentistName} on " . date('F j, Y \a\t g:i A', strtotime($appt['appt_datetime'])) . " ({$appt['reason']}) - Status: {$appt['status']}</div>";
    }

    echo "<h2 style='color: green;'> Sample Data Added Successfully!</h2>";

    echo "<div class='info'><strong>Summary:</strong><br>";
    echo "- 5 Patients created (All passwords: password123)<br>";
    echo "- 3 Future Appointments created<br>";
    echo "- 2 Past Appointments created<br><br>";
    echo "<strong>Test Accounts:</strong><br>";
    foreach ($patients as $p) {
        echo "- Email: {$p['email']} | Password: {$p['password']}<br>";
    }
    echo "<br><strong>Staff Account:</strong><br>";
    echo "- Email: staff@dentalpractice.com | Password: staff123<br>";
    echo "</div>";

    echo "<div class='success'>";
    echo "<strong>Next Steps:</strong><br>";
    echo "1. <a href='?p=login'>Login</a> as staff to view the dashboard<br>";
    echo "2. <a href='?p=staff/patients'>View Patients Report</a><br>";
    echo "3. <a href='?p=staff/appts-future'>View Future Appointments</a><br>";
    echo "4. <a href='?p=staff/appts-past'>View Past Appointments</a><br>";
    echo "5. Or login as any patient to see their appointments<br>";
    echo "</div>";

} catch (Exception $e) {
    echo "<div class='error'> Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</div>";
}

echo "</body></html>";
?>
