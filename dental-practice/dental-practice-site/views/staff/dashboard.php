<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/db.php';

// Authentication is now handled in index.php before any output

// Get some quick stats
$pdo = getDB();

// Today's Appointments
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE DATE(appt_datetime) = :today AND status != 'cancelled'");
$stmt->execute([':today' => $today]);
$todayAppts = $stmt->fetchColumn();

// New Patients This Week
$weekStart = date('Y-m-d', strtotime('monday this week'));
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = 'patient' AND DATE(created_at) >= :week_start");
$stmt->execute([':week_start' => $weekStart]);
$newPatientsWeek = $stmt->fetchColumn();

// Upcoming Procedures
$stmt = $pdo->query("SELECT COUNT(*) FROM appointments WHERE appt_datetime > NOW() AND status != 'cancelled'");
$upcomingProcedures = $stmt->fetchColumn();

// Pending Payments (placeholder)
$pendingPayments = '$5,200';
?>

<div class="content-wrapper">
    <div class="staff-dashboard">
        <header class="dashboard-header">
            <h1 class="dashboard-title">Staff Dashboard</h1>
        </header>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Today's Appointments</div>
                <div class="stat-value"><?php echo (int)$todayAppts; ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-label">New Patients This Week</div>
                <div class="stat-value"><?php echo (int)$newPatientsWeek; ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Upcoming Procedures</div>
                <div class="stat-value"><?php echo (int)$upcomingProcedures; ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Pending Payments</div>
                <div class="stat-value stat-currency"><?php echo htmlspecialchars($pendingPayments, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
        </div>

        <!-- Report Links -->
        <div class="reports-grid">
            <div class="report-card">
                <h2 class="report-title">Patients Report</h2>
                <a href="?p=staff/patients" class="btn-view-details">View Details</a>
            </div>

            <div class="report-card">
                <h2 class="report-title">Future Appointments Report</h2>
                <a href="?p=staff/appts-future" class="btn-view-details">View Details</a>
            </div>

            <div class="report-card">
                <h2 class="report-title">Past Appointments Report</h2>
                <a href="?p=staff/appts-past" class="btn-view-details">View Details</a>
            </div>
        </div>
    </div>
</div>
