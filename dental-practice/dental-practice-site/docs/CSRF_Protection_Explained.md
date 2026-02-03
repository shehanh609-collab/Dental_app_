# CSRF Protection - Visual Explanation

## What is CSRF?

**Cross-Site Request Forgery (CSRF)** is an attack where a malicious website tricks your browser into making unwanted requests to a trusted website where you're already logged in.

---

## 🚨 CSRF Attack WITHOUT Protection

```
┌─────────────────────────────────────────────────────────────┐
│ Step 1: User logs into dental-practice-site.com            │
│ Browser receives session cookie                             │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│ Step 2: User visits evil-site.com (attacker's website)     │
│ The evil site contains hidden form targeting your site     │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│ Step 3: Evil site auto-submits form to                     │
│         dental-practice-site.com/contact-handler.php        │
│                                                             │
│ Browser automatically includes session cookie! ❌           │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│ Step 4: WITHOUT CSRF PROTECTION                            │
│ ❌ Server accepts request (has valid session)              │
│ ❌ Attacker's message is posted                            │
│ ❌ User didn't consent to this action                      │
└─────────────────────────────────────────────────────────────┘
```

**Result:** Attacker successfully forges request using your session!

---

## ✅ CSRF Protection WITH Token

```
┌─────────────────────────────────────────────────────────────┐
│ Step 1: User visits Contact Form                           │
│ Server generates random CSRF token:                        │
│ Token = "a7f8e9d4c3b2a1..." (64 characters)                │
│                                                             │
│ Stored in:                                                  │
│ • Server: $_SESSION['csrf'] = "a7f8e9d4c3b2a1..."         │
│ • Form: <input name="csrf_token" value="a7f8e9d4c3b2a1...">│
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│ Step 2: User submits form                                  │
│ POST data includes:                                         │
│ • name = "John"                                            │
│ • email = "john@email.com"                                 │
│ • csrf_token = "a7f8e9d4c3b2a1..."  ✅                    │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│ Step 3: Server validates                                   │
│ if ($_POST['csrf_token'] === $_SESSION['csrf']) {         │
│     // ✅ Token matches - request is legitimate           │
│     process_form();                                        │
│ } else {                                                    │
│     // ❌ Token mismatch - potential attack               │
│     return_400_error();                                    │
│ }                                                           │
└─────────────────────────────────────────────────────────────┘
                            ↓
                    ✅ Form processed
```

---

## 🔒 How It Blocks Attacks

```
┌─────────────────────────────────────────────────────────────┐
│ Attacker's Evil Site submits form:                         │
│ POST dental-practice-site.com/contact-handler.php          │
│                                                             │
│ Data sent:                                                  │
│ • name = "Hacker"                                          │
│ • email = "attacker@evil.com"                              │
│ • csrf_token = ??? (Attacker doesn't know the token!)     │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│ Server checks:                                             │
│ POST token: (missing or wrong)                            │
│ Session token: "a7f8e9d4c3b2a1..."                        │
│                                                             │
│ ❌ Mismatch detected!                                      │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│ Response: HTTP 400 Bad Request                             │
│ Message: "CSRF token missing from form"                    │
│                                                             │
│ 🛡️ ATTACK BLOCKED!                                        │
└─────────────────────────────────────────────────────────────┘
```

**Why it works:** The attacker's website can't read the CSRF token from your dental practice site due to Same-Origin Policy. They can send requests but can't include the correct token!

---

## 🔄 Request Flow Diagram

### Normal User Request (Allowed)
```
User Browser                    Dental Practice Server
     │                                  │
     │  1. GET /contact                │
     │─────────────────────────────────>│
     │                                  │ Generate CSRF token
     │                                  │ Store in session
     │                                  │
     │  2. HTML form with token        │
     │<─────────────────────────────────│
     │  <input name="csrf_token"       │
     │   value="abc123...">             │
     │                                  │
     │  3. POST /contact-handler       │
     │  csrf_token=abc123...            │
     │─────────────────────────────────>│
     │                                  │ Verify token matches
     │                                  │ ✅ Valid!
     │                                  │ Process form
     │  4. Success message              │
     │<─────────────────────────────────│
     │                                  │
```

### CSRF Attack Request (Blocked)
```
Attacker Website            User Browser            Dental Practice Server
     │                           │                          │
     │  Evil HTML                │                          │
     │  with hidden form         │                          │
     │────────────────────────> │                          │
     │                           │                          │
     │                           │  POST /contact-handler   │
     │                           │  csrf_token=(missing)    │
     │                           │─────────────────────────>│
     │                           │                          │ Check token
     │                           │                          │ ❌ Missing!
     │                           │                          │
     │                           │  HTTP 400 Error          │
     │                           │<─────────────────────────│
     │                           │  "CSRF token missing"    │
     │                           │                          │
```

---

## 📊 Implementation Details

### Token Generation (`src/csrf.php`)

```php
function csrf_token(): string
{
    if (!isset($_SESSION['csrf'])) {
        // Generate 32 random bytes = 64 hex characters
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
```

**Security features:**
- Uses `random_bytes(32)` - cryptographically secure random generator
- 32 bytes = 2^256 possible tokens (impossible to guess)
- Stored server-side in session (attacker can't access)

### Token Validation

```php
function csrf_check(): void
{
    $posted = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf'] ?? '';

    if (!hash_equals($sessionToken, $posted)) {
        http_response_code(400);
        echo '400 Bad Request - CSRF token mismatch';
        exit;
    }
}
```

**Security features:**
- Uses `hash_equals()` - timing-attack safe comparison
- Returns HTTP 400 (Bad Request) on failure
- Stops execution immediately

### Form Integration

```php
<form method="POST" action="contact-handler.php">
    <?php echo csrf_field(); ?>  <!-- Hidden token field -->
    <input type="text" name="name">
    <input type="email" name="email">
    <button type="submit">Submit</button>
</form>
```

**Output:**
```html
<input type="hidden" name="csrf_token" value="a7f8e9d4c3b2a1...">
```

---

## 🎯 Forms Protected in Our Application

| Form | Handler | CSRF Protection |
|------|---------|-----------------|
| Login | `login-handler.php` | ✅ |
| Register | `register-handler.php` | ✅ |
| Contact | `contact-handler.php` | ✅ (bug fixed) |
| Book Appointment | `book-handler.php` | ✅ |
| Cancel Appointment | `cancel-handler.php` | ✅ |
| GDPR Request | `gdpr-request-handler.php` | ✅ |
| Export Patients | `export-patients-csv.php` | ✅ (added) |
| Export Future Appts | `export-future-appts-csv.php` | ✅ (added) |
| Export Past Appts | `export-past-appts-csv.php` | ✅ (added) |

**Total: 9 forms protected**

---

## 🔐 Additional Security Layers

Our implementation includes multiple security layers:

### 1. Session Security
```php
// Secure session configuration
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => true,      // HTTPS only
    'httponly' => true,    // No JavaScript access
    'samesite' => 'Strict' // Extra CSRF protection
]);
```

### 2. Method Enforcement (CSV Exports)
```php
// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}
```

### 3. Authentication First
```php
requireAuth();       // Must be logged in
requireStaff();      // Must be staff (for exports)
csrf_check();        // Then check CSRF token
```

**Defense in depth:** Multiple layers = stronger security

---

## 📈 Security Benefits

| Threat | Protection |
|--------|------------|
| Cross-site form submission | ✅ Blocked by CSRF token |
| Clickjacking | ✅ X-Frame-Options header |
| Session hijacking | ✅ Secure cookies + HTTPS |
| XSS (Cross-site scripting) | ✅ httponly cookies (token not accessible) |
| Timing attacks | ✅ hash_equals() comparison |
| Brute force token guessing | ✅ 2^256 possible values |

---

## 🧪 Why Testing is Important

```
Security Principle: "Trust, but verify"

✅ Code review shows implementation looks correct
✅ Testing proves it actually works in practice
✅ Documentation shows due diligence

Your test report demonstrates:
1. Understanding of CSRF vulnerability
2. Proper implementation of protection
3. Validation through testing
4. Professional security practices
```

---

## 📚 References

- **OWASP CSRF Prevention Cheat Sheet:**
  https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html

- **PHP Session Security:**
  https://www.php.net/manual/en/session.security.php

- **Random Bytes (Cryptographically Secure):**
  https://www.php.net/manual/en/function.random-bytes.php

---

## ✅ Summary

**CSRF Protection Status: FULLY IMPLEMENTED**

- ✅ All 9 forms protected with CSRF tokens
- ✅ Cryptographically secure token generation
- ✅ Server-side session storage
- ✅ Timing-safe comparison
- ✅ Method enforcement (POST required)
- ✅ Multiple security layers
- ✅ Ready for testing and documentation

**Your application is now protected against CSRF attacks!** 🛡️
