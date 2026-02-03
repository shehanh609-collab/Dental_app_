<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/csrf.php';

// Authentication is now handled in index.php before any output

$pdo = getDB();

// Handle filter and dentist filter
$filterOption = isset($_GET['filter']) && !empty($_GET['filter']) ? $_GET['filter'] : 'before_today';
$dentistFilter = isset($_GET['dentist']) && !empty($_GET['dentist']) ? (int)$_GET['dentist'] : null;

// Get all dentists for filter dropdown
$dentistStmt = $pdo->query('SELECT id, first_name, last_name FROM dentists WHERE active = 1 ORDER BY first_name, last_name');
$dentists = $dentistStmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT a.id, a.appt_datetime, a.status, a.reason,
        u.first_name AS patient_first, u.last_name AS patient_last,
        d.first_name AS dentist_first, d.last_name AS dentist_last
        FROM appointments a
        JOIN users u ON u.id = a.patient_id
        JOIN dentists d ON d.id = a.dentist_id
        WHERE a.appt_datetime < NOW()";

$params = [];

if ($dentistFilter) {
    $sql .= " AND a.dentist_id = :dentist_id";
    $params[':dentist_id'] = $dentistFilter;
}

$sql .= " ORDER BY a.appt_datetime DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content-wrapper">
    <div class="staff-report-page">
        <header class="report-header">
            <h1 class="report-title">Past Appointments Report</h1>
            <form method="POST" action="src/handlers/export-past-appts-csv.php" style="display: inline;">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filterOption, ENT_QUOTES, 'UTF-8'); ?>">
                <?php if ($dentistFilter): ?>
                <input type="hidden" name="dentist" value="<?php echo htmlspecialchars((string)$dentistFilter, ENT_QUOTES, 'UTF-8'); ?>">
                <?php endif; ?>
                <button type="submit" class="btn-export" title="Export to CSV">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    Export CSV
                </button>
            </form>
        </header>

        <div class="report-content">
            <!-- Filter Section -->
            <div class="filter-section">
                <h2 class="filter-title">Filter Appointments</h2>
                <p class="filter-desc">Select a date range to view past appointments.</p>
                <form method="get" class="filter-form">
                    <input type="hidden" name="p" value="staff/appts-past">
                    <div class="filter-row">
                        <div class="filter-group filter-group-select">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <select name="filter" class="filter-select" id="filterSelect">
                                <option value="before_today" <?php echo $filterOption === 'before_today' ? 'selected' : ''; ?>>Before Today</option>
                                <option value="last_week" <?php echo $filterOption === 'last_week' ? 'selected' : ''; ?>>Last Week</option>
                                <option value="last_month" <?php echo $filterOption === 'last_month' ? 'selected' : ''; ?>>Last Month</option>
                                <option value="all" <?php echo $filterOption === 'all' ? 'selected' : ''; ?>>All Past Appointments</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="dentist" class="filter-label">Dentist (Optional)</label>
                            <select id="dentist" name="dentist" class="filter-input">
                                <option value="">All Dentists</option>
                                <?php foreach ($dentists as $d): ?>
                                    <option value="<?php echo htmlspecialchars((string)$d['id'], ENT_QUOTES, 'UTF-8'); ?>"
                                        <?php echo ($dentistFilter === $d['id']) ? 'selected' : ''; ?>>
                                        Dr. <?php echo htmlspecialchars($d['first_name'] . ' ' . $d['last_name'], ENT_QUOTES, 'UTF-8'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="filter-group">
                            <button type="submit" class="btn-apply-filter">Apply Filter</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Appointments Table -->
            <div class="report-section">
                <h2 class="report-section-title">Past Appointments</h2>
                <p class="report-section-desc">A list of all appointments that have already occurred.</p>

                <?php if (count($rows) > 0): ?>
                    <div class="table-wrapper">
                        <table class="data-table" id="appointmentsTable">
                            <thead>
                                <tr>
                                    <th>Patient Name</th>
                                    <th>Dentist Name</th>
                                    <th>Date & Time</th>
                                    <th>Outcome/Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($r['patient_first'] . ' ' . $r['patient_last'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars('Dr. ' . $r['dentist_first'] . ' ' . $r['dentist_last'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($r['appt_datetime'])), ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <?php
                                        $status = strtolower($r['status']);
                                        $badgeClass = 'badge-' . $status;
                                        if ($status === 'cancelled') {
                                            echo '<span class="badge-cancelled">Cancelled</span>';
                                        } elseif ($status === 'completed') {
                                            echo '<span class="badge-completed">Completed</span>';
                                        } else {
                                            echo '<span class="badge-other">' . htmlspecialchars(ucfirst($r['status']), ENT_QUOTES, 'UTF-8') . '</span>';
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="no-data">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        <p>No past appointments found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
