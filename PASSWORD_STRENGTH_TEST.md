# Password Strength Display Test

## Quick Test Steps:

### Method 1: Browser Console Test
1. Open the registration page
2. Open browser console (F12 → Console)
3. Paste the contents of `test_password_strength.js` and press Enter
4. Watch the console output for test results

### Method 2: Manual Test
1. Open the registration page
2. Click on the password field
3. Type different passwords and watch for strength indicator:

**Test Passwords:**
- `weak` → Should show "Weak" in red
- `WeakPass` → Should show "Weak" in red  
- `WeakPass123` → Should show "Medium" in orange
- `StrongPass123!` → Should show "Strong" in green

### Method 3: Debug Console Commands
Open browser console and run these commands:

```javascript
// Check if password field exists
console.log('Password field:', !!document.getElementById('password'));

// Test password display function
if (window.testPasswordDisplay) {
    window.testPasswordDisplay();
} else {
    console.log('Test function not available');
}

// Manual test
const pwd = document.getElementById('password');
if (pwd) {
    pwd.value = 'Test123!';
    pwd.dispatchEvent(new Event('input', { bubbles: true }));
    
    setTimeout(() => {
        const strength = document.getElementById('password-strength-feedback');
        console.log('Strength element:', strength);
        console.log('Strength text:', strength ? strength.textContent : 'Not found');
    }, 500);
}
```

## Expected Behavior:

### Password Strength Levels:
- **Weak (Red)**: Missing multiple requirements
- **Medium (Orange)**: Has 3-4 requirements (length, letters, numbers)  
- **Strong (Green)**: Has all 5 requirements (length, uppercase, lowercase, digit, special)

### Requirements:
1. **Length**: 8-20 characters
2. **Uppercase**: At least one A-Z
3. **Lowercase**: At least one a-z  
4. **Digit**: At least one 0-9
5. **Special**: At least one special character (!@#$%^&*)

### Display Location:
The strength indicator should appear directly below the password field as you type.

## Troubleshooting:

### If strength indicator doesn't show:
1. Check browser console for JavaScript errors
2. Verify password field has ID "password"
3. Make sure validation.js loads before register.js
4. Try refreshing the page

### If colors don't show:
1. Check if CSS classes are loaded
2. The script adds inline styles as fallback
3. Look for the element with ID "password-strength-feedback"

### Debug Commands:
```javascript
// Check validation library
console.log('Validation loaded:', !!window.Validation);

// Check password functions
console.log('Password validation functions:', {
    hasUpper: typeof passwordValidation?.hasUpper,
    hasLower: typeof passwordValidation?.hasLower,
    hasDigit: typeof passwordValidation?.hasDigit,
    hasSpecial: typeof passwordValidation?.hasSpecial
});

// Find strength element
const strengthEl = document.getElementById('password-strength-feedback');
console.log('Strength element:', strengthEl);
if (strengthEl) {
    console.log('Text:', strengthEl.textContent);
    console.log('Classes:', strengthEl.className);
    console.log('Styles:', strengthEl.style.cssText);
}
```

## Success Indicators:
✅ Strength indicator appears when typing in password field  
✅ Text changes from "Weak" → "Medium" → "Strong" as password improves  
✅ Colors change: Red → Orange → Green  
✅ Missing requirements are listed for weak passwords  
✅ Console shows password validation logs  

If all tests pass, the password strength display is working correctly!