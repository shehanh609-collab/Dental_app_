<?php
declare(strict_types=1);
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/csrf.php';

// Authentication is now handled in index.php before any output

$pdo = getDB();
$stmt = $pdo->query('SELECT first_name, last_name, email, phone, created_at FROM users WHERE role = "patient" ORDER BY last_name, first_name');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="content-wrapper">
    <div class="staff-report-page">
        <header class="report-header">
            <h1 class="report-title">Patients Report</h1>
            <form method="POST" action="src/handlers/export-patients-csv.php" style="display: inline;">
                <?php echo csrf_field(); ?>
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
            <div class="report-section">
                <h2 class="report-section-title">Registered Patients</h2>
                <p class="report-section-desc">View and search through all patient records.</p>

                <!-- Search Box -->
                <div class="search-box">
                    <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    <input type="text" id="searchInput" class="search-input" placeholder="Search patients by name, email, or phone number..." />
                </div>

                <!-- Table -->
                <?php if (count($rows) > 0): ?>
                    <div class="table-wrapper">
                        <table class="data-table" id="patientsTable">
                            <thead>
                                <tr>
                                    <th>NAME</th>
                                    <th>EMAIL</th>
                                    <th>PHONE NUMBER</th>
                                    <th>DATE REGISTERED</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($r['first_name'] . ' ' . $r['last_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($r['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($r['phone'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php
                                        $date = $r['created_at'] ? date('Y-m-d', strtotime($r['created_at'])) : 'N/A';
                                        echo htmlspecialchars($date, ENT_QUOTES, 'UTF-8');
                                    ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="no-data">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                        </svg>
                        <p>No patients found in the system.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('patientsTable');

    if (searchInput && table) {
        searchInput.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const tbody = table.querySelector('tbody');
            const rows = tbody.getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const cells = row.getElementsByTagName('td');
                let found = false;

                for (let j = 0; j < cells.length; j++) {
                    const cellText = cells[j].textContent || cells[j].innerText;
                    if (cellText.toLowerCase().indexOf(filter) > -1) {
                        found = true;
                        break;
                    }
                }

                row.style.display = found ? '' : 'none';
            }
        });
    }
});
</script>
