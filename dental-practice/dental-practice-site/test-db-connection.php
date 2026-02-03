<?php
/**
 * Quick database connection test
 */
declare(strict_types=1);

require_once __DIR__ . '/src/db.php';

echo "<!DOCTYPE html><html><head><title>DB Connection Test</title>";
echo "<style>body{font-family:sans-serif;max-width:800px;margin:50px auto;padding:20px;}";
echo ".success{color:green;padding:10px;background:#e8f5e9;border-radius:5px;}";
echo ".error{color:red;padding:10px;background:#ffebee;border-radius:5px;}";
echo "table{border-collapse:collapse;width:100%;margin:20px 0;}";
echo "th,td{border:1px solid #ddd;padding:8px;text-align:left;}";
echo "th{background:#1e3a8a;color:white;}</style></head><body>";

try {
    $pdo = getDB();
    echo "<div class='success'><strong>✓ Database Connection Successful!</strong></div>";

    echo "<h2>Database Tables:</h2>";
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li><strong>{$table}</strong></li>";
    }
    echo "</ul>";

    // Show table counts
    echo "<h2>Table Statistics:</h2>";
    echo "<table>";
    echo "<tr><th>Table</th><th>Row Count</th></tr>";

    foreach ($tables as $table) {
        $count = $pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
        echo "<tr><td>{$table}</td><td>{$count}</td></tr>";
    }
    echo "</table>";

    // Show dentists
    echo "<h2>Available Dentists:</h2>";
    $dentists = $pdo->query("SELECT * FROM dentists")->fetchAll();
    if ($dentists) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Name</th><th>Specialty</th><th>Active</th></tr>";
        foreach ($dentists as $d) {
            echo "<tr>";
            echo "<td>{$d['id']}</td>";
            echo "<td>{$d['full_name']}</td>";
            echo "<td>{$d['specialty']}</td>";
            echo "<td>" . ($d['active'] ? '✓ Yes' : 'No') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }

    echo "<div class='success'>";
    echo "<h3>Ready to Use!</h3>";
    echo "<p><a href='?p=register'>Go to Register Page</a> | ";
    echo "<a href='?p=login'>Go to Login Page</a></p>";
    echo "</div>";

} catch (Exception $e) {
    echo "<div class='error'>";
    echo "<strong>✗ Database Connection Failed!</strong><br>";
    echo htmlspecialchars($e->getMessage());
    echo "</div>";
}

echo "</body></html>";
