<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/csrf.php';
?>

<div class="content-wrapper">
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <h1 class="register-title">Create Your Account</h1>
                <p class="register-subtitle">Join Dental Practice Hub today!</p>
            </div>

            <form method="post" action="src/handlers/register-handler.php" class="register-form" id="registerForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name" class="form-label">First Name</label>
                        <input
                            type="text"
                            id="first_name"
                            name="first_name"
                            class="form-input"
                            placeholder="John"
                            required
                        >
                        <span class="form-error" id="first_name_error"></span>
                    </div>

                    <div class="form-group">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            class="form-input"
                            placeholder="Doe"
                        >
                        <span class="form-error" id="last_name_error"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input"
                        placeholder="john@example.com"
                        required
                    >
                    <span class="form-error" id="email_error"></span>
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        class="form-input"
                        placeholder="(123) 456-7890"
                    >
                    <span class="form-error" id="phone_error"></span>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input"
                        placeholder="Enter password"
                        minlength="6"
                        required
                    >
                    <span class="form-error" id="password_error"></span>
                </div>

                <div class="form-group">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        class="form-input"
                        placeholder="Re-enter password"
                        minlength="6"
                        required
                    >
                    <span class="form-error" id="confirm_password_error"></span>
                </div>

                <div class="form-group">
                    <label class="form-checkbox">
                        <input type="checkbox" id="terms" name="terms" required>
                        <span>I agree to the <a href="?p=terms-of-service" target="_blank" class="link-primary">Terms of Service</a> and <a href="?p=privacy-policy" target="_blank" class="link-primary">Privacy Policy</a>.</span>
                    </label>
                    <span class="form-error" id="terms_error"></span>
                </div>

                <?php echo csrf_field(); ?>

                <button type="submit" class="btn-register">Register</button>

                <p class="register-footer">
                    Already have an account? <a href="?p=login" class="link-primary">Login here</a>
                </p>
            </form>
        </div>
    </div>
</div>
