<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/csrf.php';

// Authentication is now handled in index.php before any output

$pdo = getDB();
$stmt = $pdo->query('SELECT id, first_name, last_name, full_name, specialty FROM dentists WHERE active = 1 ORDER BY last_name, first_name');
$dentists = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get current date for date picker
$minDate = date('Y-m-d');
$defaultDate = date('Y-m-d', strtotime('+1 day'));
?>

<div class="content-wrapper">
    <div class="booking-page">
        <header class="booking-header">
            <h1 class="booking-title">Book Your Appointment</h1>
        </header>

        <div class="booking-card">
            <h2 class="booking-subtitle">Schedule Your Visit</h2>

            <form method="post" action="src/handlers/book-handler.php" class="booking-form" id="bookingForm">

                <!-- Dentist Selection -->
                <div class="form-group">
                    <label for="dentist_id" class="form-label">Preferred Dentist</label>
                    <div class="select-wrapper">
                        <svg class="select-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <select name="dentist_id" id="dentist_id" class="form-select" required>
                            <?php foreach ($dentists as $d): ?>
                                <option value="<?php echo (int)$d['id']; ?>">
                                    Dr. <?php echo htmlspecialchars($d['first_name'] . ' ' . $d['last_name'], ENT_QUOTES, 'UTF-8'); ?>
                                    <?php if (!empty($d['specialty'])): ?>
                                        - <?php echo htmlspecialchars($d['specialty'], ENT_QUOTES, 'UTF-8'); ?>
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Date Selection -->
                <div class="form-group">
                    <label for="appointment_date" class="form-label">Select Date</label>
                    <div class="date-input-wrapper">
                        <svg class="date-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <input
                            type="date"
                            name="appointment_date"
                            id="appointment_date"
                            class="form-input date-input"
                            min="<?php echo $minDate; ?>"
                            value="<?php echo $defaultDate; ?>"
                            required
                        >
                    </div>
                </div>

                <!-- Time Slots -->
                <div class="form-group">
                    <label class="form-label">Available Time Slots</label>
                    <div class="time-slots-grid">
                        <button type="button" class="time-slot" data-time="09:00">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            09:00 AM
                        </button>
                        <button type="button" class="time-slot" data-time="10:00">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            10:00 AM
                        </button>
                        <button type="button" class="time-slot" data-time="11:00">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            11:00 AM
                        </button>
                        <button type="button" class="time-slot" data-time="13:00">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            01:00 PM
                        </button>
                        <button type="button" class="time-slot" data-time="14:00">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            02:00 PM
                        </button>
                        <button type="button" class="time-slot" data-time="15:00">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            03:00 PM
                        </button>
                    </div>
                    <input type="hidden" name="appointment_time" id="appointment_time" required>
                    <input type="hidden" name="dt" id="dt" required>
                </div>

                <!-- Reason for Visit -->
                <div class="form-group">
                    <label for="reason" class="form-label">Reason for Visit (Optional)</label>
                    <textarea
                        name="reason"
                        id="reason"
                        class="form-textarea"
                        rows="4"
                        placeholder="Briefly describe the reason for your visit (e.g., routine check-up, cleaning, consultation for pain)..."
                    ></textarea>
                </div>

                <?php echo csrf_field(); ?>

                <button type="submit" class="btn-confirm-booking" id="submitBtn" disabled>
                    Confirm Booking
                </button>
            </form>
        </div>
    </div>
</div>
