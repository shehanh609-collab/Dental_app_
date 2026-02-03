# CSRF Protection - Quick Test Checklist

## 📋 Quick Testing Steps

### 1️⃣ Visual Verification (5 minutes)

**Open each page and inspect for CSRF token:**

- [ ] Login page - Right-click form → Inspect → Find `<input name="csrf_token">`
- [ ] Register page
- [ ] Contact page
- [ ] Book appointment page (login required)
- [ ] My appointments - cancel button
- [ ] GDPR request page
- [ ] Staff: Patients page - Export button
- [ ] Staff: Future appointments - Export button
- [ ] Staff: Past appointments - Export button

**Screenshot needed:** 9 screenshots showing the hidden CSRF token field

---

### 2️⃣ Successful Submission Test (3 minutes)

**Test the contact form works normally:**

1. Go to Contact page
2. Fill: Name, Email, Subject, Message
3. Screenshot: Filled form
4. Click Submit
5. Screenshot: Success message

---

### 3️⃣ Missing Token Test (2 minutes)

**Prove that forms without tokens are blocked:**

1. Open Contact page
2. Press `F12` → Console tab
3. Fill the form (don't submit yet)
4. In console, type:
   ```javascript
   document.querySelector('input[name="csrf_token"]').remove();
   ```
5. Press Enter
6. Screenshot: Console with command
7. Submit the form
8. Screenshot: "400 Bad Request - CSRF token missing" error

---

### 4️⃣ Invalid Token Test (2 minutes)

**Prove that tampered tokens are blocked:**

1. Open Contact page
2. Press `F12` → Console tab
3. Fill the form
4. In console, type:
   ```javascript
   document.querySelector('input[name="csrf_token"]').value = 'FAKE123';
   ```
5. Press Enter
6. Screenshot: Console with command
7. Submit the form
8. Screenshot: "400 Bad Request - CSRF token mismatch" error

---

### 5️⃣ CSRF Attack Simulation (5 minutes)

**Prove external sites can't forge requests:**

1. Open: `docs/csrf-attack-test.html` in browser
2. Screenshot: Attack page
3. Click "Launch Manual Attack"
4. Screenshot: Result showing attack blocked
5. Open Developer Tools (F12) → Network tab
6. Screenshot: POST request with Status 400

---

### 6️⃣ Export CSV Security (3 minutes)

**Prove CSV exports need POST + CSRF token:**

**Test A - Normal Export (Should Work):**
1. Login as staff
2. Go to Patients page
3. Press F12 → Network tab
4. Click "Export CSV"
5. Screenshot: Network tab showing POST request with 200 status
6. Screenshot: CSV file downloaded

**Test B - Direct URL (Should Fail):**
7. Copy URL: `http://localhost/dental-practice-site/src/handlers/export-patients-csv.php`
8. Open new tab, paste URL, press Enter
9. Screenshot: "405 Method Not Allowed" error

---

## 📸 Screenshot Summary

**Total screenshots needed: ~20-25**

| Test | Screenshots |
|------|-------------|
| Token presence | 9 (one per form) |
| Successful submission | 2 (filled + success) |
| Missing token | 2 (console + error) |
| Invalid token | 2 (console + error) |
| CSRF attack | 3 (page + result + network) |
| Export CSV | 4 (normal export + download + direct URL block) |

---

## 🎯 Expected Results Quick Reference

| Test | Expected Result | Status Code |
|------|----------------|-------------|
| Normal form submission | Success message | 200/302 |
| Missing CSRF token | "CSRF token missing from form" | 400 |
| Invalid CSRF token | "CSRF token mismatch" | 400 |
| Session expired | "Session expired or invalid" | 400 |
| CSRF attack from external page | "CSRF token missing" | 400 |
| CSV export via POST | Download CSV | 200 |
| CSV export via GET | "Method Not Allowed" | 405 |

---

## 💡 Pro Tips

1. **Use annotations:** After taking screenshots, use Paint or Snipping Tool to add arrows/highlights
2. **Organize files:** Create folders: `01_Token_Presence`, `02_Valid_Submission`, etc.
3. **Test in order:** Follow the checklist from top to bottom
4. **Keep dev tools open:** F12 should be open for most tests
5. **Clear browser cache:** If something doesn't work, clear cache and retry

---

## 🚨 If Tests Fail

**Token not found:**
- View page source (Ctrl+U), search for "csrf_token"
- Check that you're on the updated code

**Form still works without token:**
- Clear browser cache (Ctrl+Shift+Delete)
- Make sure you removed the token BEFORE clicking submit

**CSV export still works via GET:**
- Check file: `src/handlers/export-patients-csv.php` line 17
- Should say: `if ($_SERVER['REQUEST_METHOD'] !== 'POST')`

---

## ⏱️ Total Testing Time

- **Quick verification:** 20 minutes
- **Full documentation:** 30-40 minutes
- **Screenshot editing:** 15-20 minutes

**Total: ~1 hour for complete test report**

---

## 📝 Report Template (Copy-Paste Ready)

```
TEST REPORT: CSRF PROTECTION
============================

Application: Dental Practice Management System
Date: [DATE]
Tester: [YOUR NAME]

RESULTS: ✅ ALL TESTS PASSED

1. TOKEN PRESENCE: PASS (9/9 forms have CSRF tokens)
2. VALID SUBMISSION: PASS (Forms work normally)
3. MISSING TOKEN: PASS (Blocked with HTTP 400)
4. INVALID TOKEN: PASS (Blocked with HTTP 400)
5. CSRF ATTACK: PASS (External attacks blocked)
6. CSV EXPORT POST: PASS (POST method enforced)
7. CSV EXPORT CSRF: PASS (CSRF token required)

SECURITY FEATURES VERIFIED:
✓ 64-character random tokens
✓ Server-side session storage
✓ Timing-safe comparison (hash_equals)
✓ POST method enforcement for exports
✓ Comprehensive form coverage (9 forms)

CONCLUSION:
All CSRF protection mechanisms are functioning correctly.
The application successfully blocks unauthorized cross-site
requests while maintaining normal functionality.

[SCREENSHOTS ATTACHED]
```

---

Good luck! 🎓
