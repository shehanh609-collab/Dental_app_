<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/csrf.php';
?>

<div class="content-wrapper">
    <div class="gdpr-request-container">
        <header class="gdpr-header">
            <h1>Data Subject Rights Request</h1>
            <p class="gdpr-subtitle">Exercise your rights under UK GDPR & DPA 2018</p>
        </header>

        <div class="gdpr-info">
            <p>Under the UK General Data Protection Regulation (UK GDPR) and Data Protection Act 2018 (DPA 2018), you have the right to:</p>
            <ul>
                <li><strong>Access</strong> - Request a copy of your personal data</li>
                <li><strong>Rectify</strong> - Correct inaccurate or incomplete data</li>
                <li><strong>Erase</strong> - Request deletion of your personal data ("Right to be Forgotten")</li>
                <li><strong>Restrict</strong> - Limit how we process your data</li>
                <li><strong>Portability</strong> - Receive your data in a machine-readable format</li>
                <li><strong>Object</strong> - Object to processing based on legitimate interests</li>
            </ul>
        </div>

        <div class="gdpr-form-card">
            <h2>Submit Your Request</h2>
            <form method="post" action="src/handlers/gdpr-request-handler.php" class="gdpr-form">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="request_type" class="form-label">Type of Request *</label>
                    <select id="request_type" name="request_type" class="form-input" required>
                        <option value="">-- Select Request Type --</option>
                        <option value="access">Right of Access (Data Copy)</option>
                        <option value="rectification">Right to Rectification (Correct Data)</option>
                        <option value="erasure">Right to Erasure (Delete Account)</option>
                        <option value="restriction">Right to Restriction</option>
                        <option value="portability">Right to Data Portability</option>
                        <option value="objection">Right to Object</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="full_name" class="form-label">Full Name *</label>
                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        class="form-input"
                        placeholder="Enter your full name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input"
                        placeholder="your.email@example.com"
                        required
                    >
                    <small class="form-help">Must match the email associated with your account</small>
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        class="form-input"
                        placeholder="Optional - for verification"
                    >
                </div>

                <div class="form-group">
                    <label for="details" class="form-label">Request Details *</label>
                    <textarea
                        id="details"
                        name="details"
                        class="form-input"
                        rows="5"
                        placeholder="Please provide details about your request..."
                        required
                    ></textarea>
                    <small class="form-help">Example: "Please delete all my personal data and appointment history"</small>
                </div>

                <div class="form-group">
                    <label class="form-checkbox">
                        <input type="checkbox" name="identity_confirmed" required>
                        <span>I confirm that I am the data subject or authorized representative making this request. I understand that proof of identity may be required.</span>
                    </label>
                </div>

                <div class="gdpr-notice">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <p><strong>Response Time:</strong> We will respond to your request within 30 days as required by UK GDPR. We may request additional information to verify your identity.</p>
                </div>

                <button type="submit" class="btn btn--primary btn-submit-gdpr">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    Submit Request
                </button>
            </form>
        </div>

        <div class="gdpr-contact">
            <h3>Alternative Contact Methods</h3>
            <p>You can also exercise your rights by contacting us directly:</p>
            <ul>
                <li><strong>Email:</strong> <a href="mailto:privacy@dentalpractice.com">privacy@dentalpractice.com</a></li>
                <li><strong>Phone:</strong> +94 11 272 0505</li>
                <li><strong>Post:</strong> Data Protection Officer, Dental Practice Hub, Mount Lavinia, Sri Lanka</li>
            </ul>
        </div>

        <div class="gdpr-complaint">
            <h3>Lodge a Complaint</h3>
            <p>If you believe we have not handled your data appropriately, you can lodge a complaint with the Information Commissioner's Office (ICO):</p>
            <ul>
                <li><strong>Website:</strong> <a href="https://ico.org.uk" target="_blank">https://ico.org.uk</a></li>
                <li><strong>Helpline:</strong> 0303 123 1113</li>
            </ul>
        </div>
    </div>
</div>
