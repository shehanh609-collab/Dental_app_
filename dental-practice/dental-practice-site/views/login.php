<?php
declare(strict_types=1);
require_once __DIR__ . '/../src/csrf.php';

// handle logout query param
if (!empty($_GET['logout'])) {
    session_destroy();
    header('Location: ?p=home');
    exit;
}
?>

<div class="content-wrapper">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h1 class="login-title">Login to Dental Practice Hub</h1>
            </div>

            <!-- Role Tabs -->
            <div class="role-tabs">
                <button type="button" class="role-tab active" data-role="patient">Patient</button>
                <button type="button" class="role-tab" data-role="staff">Staff</button>
            </div>

            <form method="post" action="src/handlers/login-handler.php" class="login-form" id="loginForm">
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input"
                        placeholder="patient@example.com"
                        required
                    >
                    <span class="form-error" id="email_error"></span>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input"
                        placeholder="••••••••"
                        required
                    >
                    <span class="form-error" id="password_error"></span>
                </div>

                <!-- Hidden role input -->
                <input type="hidden" name="role" id="role" value="patient">

                <?php echo csrf_field(); ?>

                <button type="submit" class="btn-login">Login</button>

                <div class="login-links">
                    <a href="#" class="link-secondary">Forgot Password?</a>
                </div>

                <p class="login-footer">
                    Don't have an account? <a href="?p=register" class="link-primary">Register</a>
                </p>
            </form>
        </div>
    </div>
</div>
