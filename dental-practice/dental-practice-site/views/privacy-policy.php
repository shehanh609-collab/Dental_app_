<?php declare(strict_types=1); ?>

<div class="content-wrapper">
    <div class="legal-document">
        <header class="legal-header">
            <h1>Privacy Policy</h1>
            <p class="legal-meta">Last Updated: <?php echo date('d F Y'); ?></p>
        </header>

        <div class="legal-content">
            <section class="legal-section">
                <h2>1. Introduction</h2>
                <p>Dental Practice Hub ("we", "our", "us") is committed to protecting your personal data and respecting your privacy. This Privacy Policy explains how we collect, use, and safeguard your information in compliance with the UK General Data Protection Regulation (UK GDPR) and the Data Protection Act 2018 (DPA 2018).</p>
            </section>

            <section class="legal-section">
                <h2>2. Data Controller</h2>
                <p><strong>Data Controller:</strong> Dental Practice Hub</p>
                <p><strong>Contact Email:</strong> privacy@dentalpractice.com</p>
                <p><strong>Contact Phone:</strong> +94 11 272 0505</p>
                <p><strong>Address:</strong> Mount Lavinia, Sri Lanka</p>
            </section>

            <section class="legal-section">
                <h2>3. Lawful Basis for Processing</h2>
                <div class="legal-subsection">
                    <h3>3.1 Contract (Article 6(1)(b) UK GDPR)</h3>
                    <p>We process your personal data to provide the dental services you request:</p>
                    <ul>
                        <li>Creating and managing your patient account</li>
                        <li>Booking and managing appointments</li>
                        <li>Communicating about your appointments</li>
                    </ul>
                </div>

                <div class="legal-subsection">
                    <h3>3.2 Legitimate Interests (Article 6(1)(f) UK GDPR)</h3>
                    <p>We process basic operational analytics to:</p>
                    <ul>
                        <li>Improve our services and website functionality</li>
                        <li>Analyze appointment patterns for resource planning</li>
                        <li>Maintain security and prevent fraud</li>
                    </ul>
                </div>

                <div class="legal-subsection">
                    <h3>3.3 Consent</h3>
                    <p>We will obtain your explicit consent for:</p>
                    <ul>
                        <li>Marketing communications (not currently enabled)</li>
                        <li>Any processing beyond the purposes stated above</li>
                    </ul>
                </div>
            </section>

            <section class="legal-section">
                <h2>4. Data We Collect</h2>
                <div class="legal-subsection">
                    <h3>4.1 Personal Data (Data Minimization)</h3>
                    <p>We only collect data necessary for providing our services:</p>
                    <ul>
                        <li><strong>Identity Data:</strong> First name, last name</li>
                        <li><strong>Contact Data:</strong> Email address, phone number</li>
                        <li><strong>Account Data:</strong> Password (securely hashed), account type (patient/staff)</li>
                        <li><strong>Booking Metadata:</strong> Appointment date/time, dentist preference, reason for visit</li>
                        <li><strong>Technical Data:</strong> Session cookies (strictly necessary only)</li>
                    </ul>
                </div>

                <div class="legal-subsection">
                    <h3>4.2 Special Category Data</h3>
                    <p><strong>We DO NOT collect or process:</strong></p>
                    <ul>
                        <li>Medical history or health records</li>
                        <li>Detailed treatment information</li>
                        <li>Insurance or payment details</li>
                        <li>Any other sensitive personal data under Article 9 UK GDPR</li>
                    </ul>
                    <p class="legal-note">Note: The "reason for visit" field accepts only basic appointment purposes (e.g., "Checkup", "Cleaning") and does not constitute special category health data.</p>
                </div>
            </section>

            <section class="legal-section">
                <h2>5. How We Use Your Data (Purpose Limitation)</h2>
                <p>Your personal data is used strictly for the following purposes:</p>
                <ol>
                    <li>Account creation and management</li>
                    <li>Appointment booking and management</li>
                    <li>Communicating appointment confirmations and reminders</li>
                    <li>Responding to your inquiries via the contact form</li>
                    <li>Staff operational analytics (anonymized where possible)</li>
                    <li>System security and fraud prevention</li>
                </ol>
            </section>

            <section class="legal-section">
                <h2>6. Data Security (Article 32 UK GDPR)</h2>
                <p>We implement appropriate technical and organizational measures:</p>
                <ul>
                    <li><strong>Credential Hashing:</strong> Passwords stored using bcrypt with salt (PASSWORD_DEFAULT)</li>
                    <li><strong>Access Control:</strong> Role-based access (patient/staff) with authentication requirements</li>
                    <li><strong>CSRF Protection:</strong> All forms protected against Cross-Site Request Forgery</li>
                    <li><strong>SQL Injection Prevention:</strong> Prepared statements for all database queries</li>
                    <li><strong>Transport Security:</strong> HTTPS mandatory for production environments</li>
                    <li><strong>Session Security:</strong> Secure session management with regeneration on login</li>
                    <li><strong>Database Constraints:</strong> Unique indexes prevent duplicate bookings</li>
                </ul>
                <p class="legal-note"><strong>Note:</strong> Encryption at rest is not mandated for this low-sensitivity data profile but may be implemented for enhanced security.</p>
            </section>

            <section class="legal-section">
                <h2>7. Data Retention</h2>
                <div class="legal-subsection">
                    <h3>7.1 Retention Schedule</h3>
                    <ul>
                        <li><strong>Active Patient Accounts:</strong> Retained while account is active</li>
                        <li><strong>Booking Records:</strong> Retained for 3 years from appointment date for operational purposes</li>
                        <li><strong>Cancelled Appointments:</strong> Retained for 1 year for record-keeping</li>
                        <li><strong>Deleted Accounts:</strong> Personal data erased within 30 days of deletion request</li>
                    </ul>
                </div>

                <div class="legal-subsection">
                    <h3>7.2 Archiving</h3>
                    <p>After the retention period, data may be anonymized for statistical analysis or securely deleted.</p>
                </div>
            </section>

            <section class="legal-section">
                <h2>8. Your Rights Under UK GDPR</h2>
                <p>You have the following rights regarding your personal data:</p>

                <div class="legal-subsection">
                    <h3>8.1 Right of Access (Article 15)</h3>
                    <p>Request a copy of the personal data we hold about you.</p>
                </div>

                <div class="legal-subsection">
                    <h3>8.2 Right to Rectification (Article 16)</h3>
                    <p>Request correction of inaccurate or incomplete data.</p>
                </div>

                <div class="legal-subsection">
                    <h3>8.3 Right to Erasure (Article 17) - "Right to be Forgotten"</h3>
                    <p>Request deletion of your personal data (subject to legal obligations).</p>
                </div>

                <div class="legal-subsection">
                    <h3>8.4 Right to Restriction of Processing (Article 18)</h3>
                    <p>Request temporary halt of data processing under certain circumstances.</p>
                </div>

                <div class="legal-subsection">
                    <h3>8.5 Right to Data Portability (Article 20)</h3>
                    <p>Receive your data in a structured, machine-readable format.</p>
                </div>

                <div class="legal-subsection">
                    <h3>8.6 Right to Object (Article 21)</h3>
                    <p>Object to processing based on legitimate interests.</p>
                </div>

                <div class="legal-subsection">
                    <h3>8.7 How to Exercise Your Rights</h3>
                    <p>To exercise any of these rights, please:</p>
                    <ul>
                        <li>Email us at: <a href="mailto:privacy@dentalpractice.com">privacy@dentalpractice.com</a></li>
                        <li>Use the <a href="?p=gdpr-request">Data Subject Rights Request Form</a></li>
                        <li>Contact us via phone: +94 11 272 0505</li>
                    </ul>
                    <p>We will respond to your request within <strong>30 days</strong> as required by UK GDPR.</p>
                </div>
            </section>

            <section class="legal-section">
                <h2>9. Cookies & PECR Compliance</h2>
                <p>In accordance with the Privacy and Electronic Communications Regulations (PECR):</p>

                <div class="legal-subsection">
                    <h3>9.1 Strictly Necessary Cookies</h3>
                    <p>We use <strong>only one cookie</strong> - a PHP session cookie:</p>
                    <ul>
                        <li><strong>Name:</strong> PHPSESSID</li>
                        <li><strong>Purpose:</strong> Maintain your logged-in session</li>
                        <li><strong>Type:</strong> Strictly necessary (no consent required under PECR)</li>
                        <li><strong>Duration:</strong> Session only (deleted when browser closes)</li>
                        <li><strong>Data Stored:</strong> Random session identifier only</li>
                    </ul>
                </div>

                <div class="legal-subsection">
                    <h3>9.2 No Marketing or Analytics Cookies</h3>
                    <p>We do NOT use:</p>
                    <ul>
                        <li>Third-party analytics cookies (e.g., Google Analytics)</li>
                        <li>Marketing or advertising cookies</li>
                        <li>Social media cookies</li>
                        <li>Tracking cookies</li>
                    </ul>
                </div>
            </section>

            <section class="legal-section">
                <h2>10. Data Sharing & Third Parties</h2>
                <p>We <strong>do not sell, rent, or share</strong> your personal data with third parties except:</p>
                <ul>
                    <li>When required by law or legal process</li>
                    <li>To protect our rights, property, or safety</li>
                    <li>With your explicit consent</li>
                </ul>
                <p>We do not use third-party service providers for hosting or analytics.</p>
            </section>

            <section class="legal-section">
                <h2>11. International Transfers</h2>
                <p>Your data is stored locally within our database server. We do not transfer personal data outside of Sri Lanka without appropriate safeguards.</p>
            </section>

            <section class="legal-section">
                <h2>12. Automated Decision-Making</h2>
                <p>We do not use automated decision-making or profiling as defined in Article 22 UK GDPR.</p>
            </section>

            <section class="legal-section">
                <h2>13. Children's Privacy</h2>
                <p>Our services are not directed at children under 16. We do not knowingly collect data from children without parental consent.</p>
            </section>

            <section class="legal-section">
                <h2>14. Changes to This Policy</h2>
                <p>We may update this Privacy Policy from time to time. We will notify you of significant changes via email or prominent notice on our website.</p>
            </section>

            <section class="legal-section">
                <h2>15. Complaints</h2>
                <p>If you believe we have not handled your data in accordance with UK GDPR, you have the right to lodge a complaint with:</p>
                <p><strong>Information Commissioner's Office (ICO)</strong><br>
                Website: <a href="https://ico.org.uk" target="_blank">https://ico.org.uk</a><br>
                Helpline: 0303 123 1113</p>
            </section>

            <section class="legal-section">
                <h2>16. Contact Us</h2>
                <p>For any questions about this Privacy Policy or your personal data:</p>
                <ul>
                    <li><strong>Email:</strong> <a href="mailto:privacy@dentalpractice.com">privacy@dentalpractice.com</a></li>
                    <li><strong>Phone:</strong> +94 11 272 0505</li>
                    <li><strong>Address:</strong> Dental Practice Hub, Mount Lavinia, Sri Lanka</li>
                </ul>
            </section>
        </div>
    </div>
</div>
