<?php declare(strict_types=1); ?>
<?php if (empty($_COOKIE['cookie_notice_accepted'])): ?>
<div class="cookie-notice" id="cookieNotice">
    <div class="cookie-notice__content">
        <div class="cookie-notice__icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="16" x2="12" y2="12"></line>
                <line x1="12" y1="8" x2="12.01" y2="8"></line>
            </svg>
        </div>
        <div class="cookie-notice__text">
            <p><strong>Cookie Notice</strong></p>
            <p>This website uses only one strictly necessary session cookie (PHPSESSID) to maintain your login session. No consent is required under PECR as this cookie is essential for the service you requested. No tracking, analytics, or marketing cookies are used.</p>
            <p>By continuing to use this site, you acknowledge this cookie usage. Read our <a href="?p=privacy-policy">Privacy Policy</a> for more information.</p>
        </div>
        <button class="cookie-notice__accept" onclick="acceptCookieNotice()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            I Understand
        </button>
    </div>
</div>

<script>
function acceptCookieNotice() {
    // Set cookie to remember user acknowledged the notice (30 days)
    const date = new Date();
    date.setTime(date.getTime() + (30 * 24 * 60 * 60 * 1000));
    document.cookie = 'cookie_notice_accepted=1; expires=' + date.toUTCString() + '; path=/; SameSite=Strict';

    // Hide the notice
    const notice = document.getElementById('cookieNotice');
    if (notice) {
        notice.style.animation = 'slideOut 0.3s ease forwards';
        setTimeout(() => notice.remove(), 300);
    }
}
</script>
<?php endif; ?>
