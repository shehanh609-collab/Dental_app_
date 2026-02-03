# CSRF Protection Testing Guide

## Overview
This guide provides step-by-step instructions for testing and documenting CSRF protection in the dental practice application.

---

## Test Cases

### Test Case 1: Verify CSRF Tokens Are Present in Forms

**Objective:** Confirm that all forms include CSRF tokens

**Steps:**
1. Open the application in your browser
2. Navigate to each form page
3. Right-click on the page → "Inspect" or press F12
4. Go to "Elements" or "Inspector" tab
5. Find the `<form>` element
6. Look for a hidden input field: `<input type="hidden" name="csrf_token" value="...">`

**Forms to Check:**
- Login page (`/index.php?p=login`)
- Registration page (`/index.php?p=register`)
- Contact form (`/index.php?p=contact`)
- Book appointment (`/index.php?p=book`) - requires login
- My appointments - cancel button (`/index.php?p=my-appointments`) - requires login
- GDPR request (`/index.php?p=gdpr-request`)
- Staff: Export Patients button (`/index.php?p=staff/patients`) - requires staff login
- Staff: Export Future Appointments (`/index.php?p=staff/appts-future`) - requires staff login
- Staff: Export Past Appointments (`/index.php?p=staff/appts-past`) - requires staff login

**Screenshot Requirements:**
- Capture the HTML source showing the `csrf_token` hidden field
- Highlight the token field in the screenshot
- Take one screenshot per form (9 total)

**Expected Result:** ✓ All forms contain a hidden CSRF token field

---

### Test Case 2: Successful Form Submission (Valid Token)

**Objective:** Verify forms work normally with valid CSRF tokens

**Steps:**
1. Navigate to a form (e.g., Contact form)
2. Fill in all required fields
3. **Screenshot 1:** Filled form before submission
4. Click Submit button
5. **Screenshot 2:** Success message displayed

**Forms to Test:**
- Contact form (easiest to test)
- Login form
- Registration form (use test data)

**Expected Result:** ✓ Form submits successfully and shows success message

---

### Test Case 3: Missing CSRF Token (Security Block)

**Objective:** Verify that requests without CSRF tokens are blocked

**Steps:**
1. Open Contact form (`/index.php?p=contact`)
2. Press F12 to open Developer Tools
3. Go to "Console" tab
4. Fill in the form fields
5. **Before submitting**, run this JavaScript in console:
   ```javascript
   // Remove the CSRF token
   document.querySelector('input[name="csrf_token"]').remove();
   ```
6. **Screenshot 1:** Console showing the command executed
7. Try to submit the form
8. **Screenshot 2:** Error message "400 Bad Request - CSRF token missing from form"

**Expected Result:** ✓ Form submission blocked with HTTP 400 error

---

### Test Case 4: Invalid CSRF Token (Security Block)

**Objective:** Verify that requests with tampered tokens are blocked

**Steps:**
1. Open Contact form (`/index.php?p=contact`)
2. Press F12 → Console tab
3. Fill in the form fields
4. **Before submitting**, run this JavaScript:
   ```javascript
   // Tamper with the CSRF token
   document.querySelector('input[name="csrf_token"]').value = 'INVALID_TOKEN_12345';
   ```
5. **Screenshot 1:** Console showing the tampered token value
6. Try to submit the form
7. **Screenshot 2:** Error message "400 Bad Request - CSRF token mismatch"

**Expected Result:** ✓ Form submission blocked with HTTP 400 error

---

### Test Case 5: Cross-Site Request Forgery Attack Simulation

**Objective:** Demonstrate that external sites cannot forge requests

**Steps:**

#### Part A: Create Malicious HTML File

1. Create a file named `csrf-attack-test.html` on your Desktop
2. Add this content:

```html
<!DOCTYPE html>
<html>
<head>
    <title>CSRF Attack Test</title>
</head>
<body>
    <h1>CSRF Attack Simulation</h1>
    <p>This page attempts to submit a contact form to your dental practice site without permission.</p>

    <form id="attackForm" method="POST" action="http://localhost/dental-practice-site/src/handlers/contact-handler.php">
        <input type="hidden" name="name" value="Attacker">
        <input type="hidden" name="email" value="attacker@evil.com">
        <input type="hidden" name="subject" value="Hacked">
        <input type="hidden" name="message" value="This message was sent via CSRF attack!">
        <!-- Note: NO CSRF TOKEN HERE -->
    </form>

    <button onclick="document.getElementById('attackForm').submit()">Launch Attack</button>

    <script>
        // Auto-submit after 2 seconds
        setTimeout(() => {
            console.log('Attempting CSRF attack...');
            document.getElementById('attackForm').submit();
        }, 2000);
    </script>
</body>
</html>
```

3. **Screenshot 1:** The HTML file content in notepad

#### Part B: Execute Attack

4. Make sure you're logged into the dental practice site
5. Open `csrf-attack-test.html` in your browser (double-click it)
6. **Screenshot 2:** The attack page in browser
7. Wait for auto-submit or click "Launch Attack"
8. **Screenshot 3:** Error page showing "400 Bad Request - CSRF token missing from form"

**Expected Result:** ✓ Attack blocked - external site cannot submit forms without valid CSRF token

---

### Test Case 6: Export CSV with POST + CSRF (Staff Feature)

**Objective:** Verify CSV exports require POST method and CSRF token

**Steps:**

#### Part A: Normal Export (Should Work)

1. Login as staff user
2. Navigate to Staff Dashboard → Patients Report
3. Open Developer Tools (F12) → Network tab
4. **Screenshot 1:** Page showing "Export CSV" button
5. Click "Export CSV" button
6. **Screenshot 2:** Network tab showing:
   - Request URL: `export-patients-csv.php`
   - Request Method: `POST`
   - Form Data including `csrf_token`
7. **Screenshot 3:** CSV file downloaded successfully

#### Part B: Direct GET Request (Should Fail)

8. Copy the export handler URL: `http://localhost/dental-practice-site/src/handlers/export-patients-csv.php`
9. Open a new browser tab
10. Paste the URL in address bar and press Enter
11. **Screenshot 4:** Error page showing "405 Method Not Allowed - Use POST"

**Expected Result:**
- ✓ POST with CSRF token: Export succeeds
- ✓ Direct GET request: Blocked with HTTP 405 error

---

### Test Case 7: Session Timeout - Token Expiry

**Objective:** Verify expired sessions invalidate CSRF tokens

**Steps:**
1. Open Contact form and fill it out
2. **Screenshot 1:** Form filled and ready to submit
3. Open a new browser tab
4. Navigate to: `http://localhost/dental-practice-site/src/handlers/logout-handler.php` (if exists) OR manually delete cookies:
   - F12 → Application/Storage tab
   - Cookies → Delete session cookie
5. **Screenshot 2:** Session cookie deleted
6. Return to contact form tab
7. Submit the form
8. **Screenshot 3:** Error "400 Bad Request - Session expired or invalid"

**Expected Result:** ✓ Form submission blocked when session is invalid

---

### Test Case 8: Browser Console - CSRF Token Verification

**Objective:** Verify token is properly stored in session

**Steps:**
1. Open any form page
2. Press F12 → Console
3. Run this JavaScript:
   ```javascript
   // Get CSRF token from form
   const token = document.querySelector('input[name="csrf_token"]').value;
   console.log('CSRF Token:', token);
   console.log('Token Length:', token.length);
   console.log('Token Format Valid:', /^[a-f0-9]{64}$/.test(token));
   ```
4. **Screenshot:** Console output showing:
   - 64-character hexadecimal token
   - Token format validation: true

**Expected Result:** ✓ Token is 64 hex characters (32 random bytes)

---

### Test Case 9: Multiple Forms - Unique vs Shared Tokens

**Objective:** Understand token generation behavior

**Steps:**
1. Open Contact form in Tab 1
2. Copy CSRF token value (right-click input → Inspect → copy value)
3. Open Login form in Tab 2
4. Copy CSRF token value
5. **Screenshot:** Both tokens displayed (they should be identical - same session)

**Note:** This is EXPECTED behavior - one token per session, not per form.

---

## Screenshot Organization for Test Report

### Recommended Structure:

```
Screenshots/
├── 01_Token_Presence/
│   ├── 01_login_form_token.png
│   ├── 02_register_form_token.png
│   ├── 03_contact_form_token.png
│   ├── 04_book_form_token.png
│   ├── 05_cancel_form_token.png
│   ├── 06_gdpr_form_token.png
│   ├── 07_export_patients_token.png
│   ├── 08_export_future_token.png
│   └── 09_export_past_token.png
│
├── 02_Valid_Submission/
│   ├── contact_form_filled.png
│   └── contact_form_success.png
│
├── 03_Missing_Token_Block/
│   ├── console_remove_token.png
│   └── error_400_missing_token.png
│
├── 04_Invalid_Token_Block/
│   ├── console_tamper_token.png
│   └── error_400_token_mismatch.png
│
├── 05_CSRF_Attack_Simulation/
│   ├── attack_html_file.png
│   ├── attack_page_browser.png
│   └── attack_blocked_error.png
│
├── 06_Export_CSV_POST/
│   ├── export_button.png
│   ├── network_tab_post_request.png
│   ├── csv_download_success.png
│   └── direct_get_blocked.png
│
├── 07_Session_Timeout/
│   ├── form_filled.png
│   ├── session_deleted.png
│   └── expired_session_error.png
│
└── 08_Token_Verification/
    └── console_token_validation.png
```

---

## Testing 

- [ ] Test Case 1: All 9 forms have CSRF tokens
- [ ] Test Case 2: Valid submission works (3 forms)
- [ ] Test Case 3: Missing token blocked
- [ ] Test Case 4: Invalid token blocked
- [ ] Test Case 5: CSRF attack blocked
- [ ] Test Case 6: CSV exports require POST + CSRF
- [ ] Test Case 7: Session timeout invalidates token
- [ ] Test Case 8: Token format validated
- [ ] Test Case 9: Token behavior documented

---

## Additional Tools

### Browser Extensions for Testing:
- **EditThisCookie** - Modify/delete session cookies
- **Tamper Chrome** - Intercept and modify requests
- **Postman** - Test API endpoints manually

### Command Line Testing (cURL):

```bash
# Test 1: POST without CSRF token (should fail)
curl -X POST http://localhost/dental-practice-site/src/handlers/contact-handler.php \
  -d "name=Test&email=test@test.com&subject=Test&message=Test"

# Test 2: GET request to export handler (should fail with 405)
curl -X GET http://localhost/dental-practice-site/src/handlers/export-patients-csv.php
```

---

## Expected Test Results Summary

| Test Case | Expected Result | Status |
|-----------|-----------------|--------|
| Forms have CSRF tokens | All 9 forms include hidden token field | ✓ PASS |
| Valid submission | Form submits successfully | ✓ PASS |
| Missing token | HTTP 400 - Token missing | ✓ PASS |
| Invalid token | HTTP 400 - Token mismatch | ✓ PASS |
| CSRF attack | HTTP 400 - Attack blocked | ✓ PASS |
| CSV export POST | Export succeeds with POST | ✓ PASS |
| CSV export GET | HTTP 405 - Method not allowed | ✓ PASS |
| Session timeout | HTTP 400 - Session invalid | ✓ PASS |
| Token format | 64 hex characters | ✓ PASS |

---

## Report Template

Use this template for your test report:

```
CSRF PROTECTION TEST REPORT
Dental Practice Management System

Date: [Current Date]
Tester: [Your Name]
Environment: Windows 10, XAMPP, PHP 8.x

EXECUTIVE SUMMARY:
All 9 forms in the application have been secured with CSRF protection.
Testing confirmed that all malicious requests are blocked while legitimate
requests function normally.

PROTECTION COVERAGE:
✓ 6 User Forms (Login, Register, Contact, Book, Cancel, GDPR)
✓ 3 CSV Export Functions (Patients, Future Appts, Past Appts)

SECURITY FEATURES IMPLEMENTED:
- 64-character random tokens (32 bytes)
- Server-side session storage
- Timing-safe token comparison
- POST method enforcement for exports
- Automatic session expiry handling

TEST RESULTS: 9/9 PASSED
[Insert screenshots organized by test case]

CONCLUSION:
The CSRF protection implementation successfully prevents all tested
attack vectors while maintaining normal application functionality.
```

---

## Quick Testing Tips

1. **Use Incognito/Private windows** for clean session testing
2. **Keep Developer Tools open** throughout testing
3. **Take screenshots immediately** after each action
4. **Annotate screenshots** with arrows/highlights (use Snipping Tool or Greenshot)
5. **Test both success and failure cases** for complete coverage
6. **Document the browser version** you're using for testing

---

## Common Issues During Testing

**Issue:** Can't see CSRF token in form
- **Solution:** View page source (Ctrl+U) and search for "csrf_token"

**Issue:** Form still works after removing token
- **Solution:** Clear browser cache and ensure you're testing the updated code

**Issue:** CSV export doesn't trigger
- **Solution:** Ensure you're logged in as staff user

**Issue:** Can't simulate CSRF attack
- **Solution:** Ensure the attack HTML file uses the correct localhost URL

---

Good luck with your testing!
