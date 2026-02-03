<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/csrf.php';

// Authentication is now handled in index.php before any output

$pdo = getDB();
$user = $_SESSION['user'];

// Get appointments with dentist information
$stmt = $pdo->prepare("
    SELECT
        a.id,
        a.appt_datetime,
        a.status,
        a.reason,
        d.first_name AS dentist_first,
        d.last_name AS dentist_last,
        d.specialty
    FROM appointments a
    JOIN dentists d ON d.id = a.dentist_id
    WHERE a.patient_id = :pid
    ORDER BY a.appt_datetime DESC
");
$stmt->execute([':pid' => $user['id']]);
$all = $stmt->fetchAll(PDO::FETCH_ASSOC);

$now = new DateTimeImmutable('now');
$upcoming = array_filter($all, function($a) use ($now) {
    return new DateTimeImmutable($a['appt_datetime']) >= $now && ($a['status'] ?? '') !== 'cancelled';
});
$past = array_filter($all, function($a) use ($now) {
    return new DateTimeImmutable($a['appt_datetime']) < $now;
});
?>

<div class="content-wrapper">
    <div class="appointments-page">
        <header class="appointments-header">
            <h1 class="appointments-title">My Appointments</h1>
        </header>

        <!-- Upcoming Appointments -->
        <section class="appointments-section">
            <h2 class="section-title">Upcoming Appointments</h2>

            <?php if (empty($upcoming)): ?>
                <div class="no-appointments">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <p>No upcoming appointments.</p>
                    <a href="?p=book" class="btn-book-new">Book an Appointment</a>
                </div>
            <?php else: ?>
                <div class="appointments-grid">
                    <?php foreach ($upcoming as $a):
                        $apptDate = new DateTimeImmutable($a['appt_datetime']);
                        $dateFormatted = $apptDate->format('l, F j, Y');
                        $timeFormatted = $apptDate->format('g:i A');
                    ?>
                        <div class="appointment-card">
                            <div class="appointment-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                            </div>

                            <div class="appointment-details">
                                <div class="appointment-date">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    <?php echo htmlspecialchars($dateFormatted, ENT_QUOTES, 'UTF-8'); ?>
                                </div>

                                <div class="appointment-time">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    <?php echo htmlspecialchars($timeFormatted, ENT_QUOTES, 'UTF-8'); ?>
                                </div>

                                <div class="appointment-dentist">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    Dr. <?php echo htmlspecialchars($a['dentist_first'] . ' ' . $a['dentist_last'], ENT_QUOTES, 'UTF-8'); ?>
                                </div>

                                <?php if (!empty($a['specialty'])): ?>
                                    <div class="appointment-specialty">
                                        <?php echo htmlspecialchars($a['specialty'], ENT_QUOTES, 'UTF-8'); ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($a['reason'])): ?>
                                    <div class="appointment-reason">
                                        <strong>Reason:</strong> <?php echo htmlspecialchars($a['reason'], ENT_QUOTES, 'UTF-8'); ?>
                                    </div>
                                <?php endif; ?>

                                <span class="status-badge status-<?php echo strtolower($a['status']); ?>">
                                    <?php echo htmlspecialchars(ucfirst($a['status']), ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </div>

                            <form method="post" action="src/handlers/cancel-handler.php" class="cancel-form" onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="id" value="<?php echo (int)$a['id']; ?>">
                                <button type="submit" class="btn-cancel-appointment">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="15" y1="9" x2="9" y2="15"></line>
                                        <line x1="9" y1="9" x2="15" y2="15"></line>
                                    </svg>
                                    Cancel Appointment
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Past Appointments -->
        <section class="appointments-section">
            <h2 class="section-title">Past Appointments</h2>

            <?php if (empty($past)): ?>
                <div class="no-appointments">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <p>No past appointments.</p>
                </div>
            <?php else: ?>
                <div class="appointments-grid">
                    <?php foreach ($past as $a):
                        $apptDate = new DateTimeImmutable($a['appt_datetime']);
                        $dateFormatted = $apptDate->format('l, F j, Y');
                        $timeFormatted = $apptDate->format('g:i A');
                    ?>
                        <div class="appointment-card past-appointment">
                            <div class="appointment-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>

                            <div class="appointment-details">
                                <div class="appointment-date">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                        <line x1="16" y1="2" x2="16" y2="6"></line>
                                        <line x1="8" y1="2" x2="8" y2="6"></line>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                    <?php echo htmlspecialchars($dateFormatted, ENT_QUOTES, 'UTF-8'); ?>
                                </div>

                                <div class="appointment-time">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    <?php echo htmlspecialchars($timeFormatted, ENT_QUOTES, 'UTF-8'); ?>
                                </div>

                                <div class="appointment-dentist">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                    Dr. <?php echo htmlspecialchars($a['dentist_first'] . ' ' . $a['dentist_last'], ENT_QUOTES, 'UTF-8'); ?>
                                </div>

                                <?php if (!empty($a['reason'])): ?>
                                    <div class="appointment-reason">
                                        <strong>Reason:</strong> <?php echo htmlspecialchars($a['reason'], ENT_QUOTES, 'UTF-8'); ?>
                                    </div>
                                <?php endif; ?>

                                <span class="status-badge status-<?php echo strtolower($a['status']); ?>">
                                    <?php echo htmlspecialchars(ucfirst($a['status']), ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>
