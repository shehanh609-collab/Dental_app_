<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/csrf.php';
?>

<div class="content-wrapper">
    <div class="contact-page">
        <header class="contact-header">
            <h1 class="contact-title">Contact Our Dental Practice</h1>
        </header>

        <div class="contact-content">
            <!-- Clinic Information -->
            <div class="clinic-info">
                <h2 class="section-heading">Clinic Information</h2>

                <div class="info-item">
                    <div class="info-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <div class="info-content">
                        <h3 class="info-label">Address</h3>
                        <p class="info-text">789 Bright Smile Avenue, Mount Lavinia<br>Sri Lanka, 90210</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </div>
                    <div class="info-content">
                        <h3 class="info-label">Opening Hours</h3>
                        <p class="info-text">
                            Monday - Friday: 9:00 AM - 6:00 PM<br>
                            Saturday: 10:00 AM - 2:00 PM<br>
                            Sunday: Closed
                        </p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <div class="info-content">
                        <h3 class="info-label">Phone Number</h3>
                        <p class="info-text">+94 11 272 0505</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                    </div>
                    <div class="info-content">
                        <h3 class="info-label">Email Address</h3>
                        <p class="info-text">contact@dentalpracticehub.com</p>
                    </div>
                </div>

                <!-- Google Map -->
                <div class="map-container">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63371.80313881849!2d79.83184857910156!3d6.835811399999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25a44e5d7c0c9%3A0x5e68edc4867b2b82!2sMount%20Lavinia%2C%20Sri%20Lanka!5e0!3m2!1sen!2sus!4v1234567890123!5m2!1sen!2sus"
                        width="100%"
                        height="300"
                        style="border:0; border-radius:12px;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form-section">
                <h2 class="section-heading">Send Us a Message</h2>

                <form method="post" action="src/handlers/contact-handler.php" class="contact-form" id="contactForm">
                    <div class="form-group">
                        <label for="name" class="form-label">Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-input"
                            placeholder="Your Name"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input"
                            placeholder="your@example.com"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="subject" class="form-label">Subject</label>
                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            class="form-input"
                            placeholder="Inquiry Subject"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="message" class="form-label">Message</label>
                        <textarea
                            id="message"
                            name="message"
                            class="form-textarea"
                            placeholder="Type your message here..."
                            rows="5"
                            required
                        ></textarea>
                    </div>

                    <?php echo csrf_field(); ?>

                    <button type="submit" class="btn-send-message">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>
