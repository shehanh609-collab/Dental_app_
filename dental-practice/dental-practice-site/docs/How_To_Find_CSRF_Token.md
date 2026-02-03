# How to Find the CSRF Token Field

## Important: The Field Name is `csrf_token` (NOT `csrf`)

The CSRF protection uses the field name **`csrf_token`** with an underscore.

---

## Quick Methods to Find It

### Method 1: Use the Test Page (EASIEST) ⭐

1. Open in browser: `http://localhost/dental-practice-site/test-csrf-token-visibility.php`
2. Click the green button: "🔍 Inspect Form & Highlight Token"
3. The CSRF token will become visible in yellow
4. Take your screenshot!

---

### Method 2: View Page Source

1. Go to any form page (e.g., Contact page)
2. Press **`Ctrl+U`** (View Source)
3. Press **`Ctrl+F`** (Find)
4. Search for: **`csrf_token`**
5. You'll see: `<input type="hidden" name="csrf_token" value="...">`
6. Screenshot this line!

---

### Method 3: Browser Developer Tools

1. Go to any form page
2. Press **`F12`** (Open Developer Tools)
3. Go to **"Elements"** or **"Inspector"** tab
4. Press **`Ctrl+F`** (Find in HTML)
5. Search for: **`csrf_token`**
6. The hidden input field will be highlighted
7. Screenshot it!

---

### Method 4: JavaScript Console

1. Go to any form page
2. Press **`F12`** → **Console** tab
3. Paste this code:

```javascript
const token = document.querySelector('input[name="csrf_token"]');
console.log('Token found:', token);
console.log('Token value:', token.value);
console.log('Token length:', token.value.length);
```

4. Press Enter
5. You'll see the token details in console
6. Screenshot it!

---

## What to Look For

### The HTML will look like this:

```html
<input type="hidden" name="csrf_token" value="a7f8e9d4c3b2a1567890abcdef1234567890abcdef1234567890abcdef123456">
```

### Key parts to identify:

| Attribute | Value | Description |
|-----------|-------|-------------|
| `type` | `hidden` | The field is invisible on the page |
| `name` | **`csrf_token`** | This is the field name (with underscore!) |
| `value` | `a7f8...` | A 64-character hexadecimal string |

---

## Common Issues

### ❌ Issue 1: "I searched for `name="csrf"` but found nothing"

**Solution:** Search for **`csrf_token`** (with underscore), not just `csrf`

---

### ❌ Issue 2: "The field is not visible on the page"

**Correct!** The field is **intentionally hidden** (type="hidden"). That's normal.

**To see it:**
- Use Method 1 (test page) which makes it visible
- Or use F12 → Elements tab to view the HTML
- Or use Ctrl+U to view page source

---

### ❌ Issue 3: "I see the form but no csrf_token field"

**Possible causes:**

1. **Browser cache** - Clear cache: `Ctrl+Shift+Delete`
2. **Old code** - Refresh the page: `F5` or `Ctrl+F5`
3. **Wrong page** - Make sure you're on one of these pages:
   - /index.php?p=login
   - /index.php?p=register
   - /index.php?p=contact
   - /index.php?p=book
   - /index.php?p=my-appointments
   - /index.php?p=gdpr-request
   - /index.php?p=staff/patients
   - /index.php?p=staff/appts-future
   - /index.php?p=staff/appts-past

---

### ❌ Issue 4: "The token value is very long"

**Correct!** The token should be **64 characters** long (hexadecimal: 0-9, a-f).

Example: `a7f8e9d4c3b2a1567890abcdef1234567890abcdef1234567890abcdef123456`

This is intentional for security.

---

## Screenshots Required

For each form, you need to show:

1. **The HTML source** with the line:
   ```html
   <input type="hidden" name="csrf_token" value="...">
   ```

2. **Highlight these parts:**
   - The field name: `name="csrf_token"`
   - The token value (at least first 20 characters visible)

---

## Quick Test

**Right now, do this 3-minute test:**

1. Open: `http://localhost/dental-practice-site/test-csrf-token-visibility.php`
2. You'll immediately see your CSRF token displayed
3. Click "🔍 Inspect Form & Highlight Token"
4. Take a screenshot
5. Done! You now have proof that CSRF tokens exist

---

## Step-by-Step Screenshot Guide

### For Contact Form (Example):

1. **Open contact page:**
   ```
   http://localhost/dental-practice-site/index.php?p=contact
   ```

2. **Right-click anywhere on the page → "Inspect"** (or press F12)

3. **In Developer Tools:**
   - Click "Elements" tab (Chrome) or "Inspector" tab (Firefox)
   - Press `Ctrl+F` to open search box
   - Type: `csrf_token`
   - Press Enter

4. **You'll see this line highlighted:**
   ```html
   <input type="hidden" name="csrf_token" value="abc123...">
   ```

5. **Take screenshot:**
   - Use Windows Snipping Tool: `Win+Shift+S`
   - Capture the line with csrf_token
   - Save as: `01_Token_Presence/03_contact_form_token.png`

6. **Repeat for all 9 forms!**

---

## Visual Guide

```
Browser Window
├─ Address Bar: localhost/dental-practice-site/index.php?p=contact
├─ Contact Form (visible)
│  ├─ Name field (visible)
│  ├─ Email field (visible)
│  ├─ Subject field (visible)
│  ├─ Message field (visible)
│  └─ CSRF Token field (HIDDEN - not visible here)
│
└─ Developer Tools (F12)
   └─ Elements Tab
      └─ <form> element
         ├─ <input name="name">
         ├─ <input name="email">
         ├─ <input name="subject">
         ├─ <textarea name="message">
         ├─ <input type="hidden" name="csrf_token" value="..."> ← SCREENSHOT THIS!
         └─ <button>
```

---

## Alternative: Make Hidden Field Visible

Run this in Console (F12 → Console tab):

```javascript
// Find the CSRF token field
const tokenField = document.querySelector('input[name="csrf_token"]');

// Make it visible
tokenField.type = 'text';  // Change from 'hidden' to 'text'
tokenField.style.display = 'block';
tokenField.style.background = 'yellow';
tokenField.style.padding = '10px';
tokenField.style.marginTop = '10px';
tokenField.style.border = '3px solid red';
tokenField.style.fontSize = '14px';

// Add a label
const label = document.createElement('div');
label.innerHTML = '⬇️ CSRF TOKEN (normally hidden):';
label.style.fontWeight = 'bold';
tokenField.parentElement.insertBefore(label, tokenField);

alert('CSRF token is now visible! Scroll down to see it.');
```

After running this, the CSRF token will appear on the page in a yellow box!

---

## Summary

**Search for:** `csrf_token` (with underscore)
**NOT:** `csrf` or `name="csrf"`

**Use the test page for easiest results:**
```
http://localhost/dental-practice-site/test-csrf-token-visibility.php
```

**If you still can't find it, the problem might be:**
1. Browser cache (clear it)
2. Wrong search term (use `csrf_token` not `csrf`)
3. Need to refresh page (F5)

---

Good luck! 🎓
