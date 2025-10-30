Prem Fitness Gym - Login Process Flow Documentation
==================================================

This document explains the complete login authentication flow for the Prem Fitness Gym system.

## Overview
The login process implements a secure authentication system with progressive lockouts, session management, and client-side validation. It prevents brute force attacks while providing a smooth user experience.

## Login Flow Steps

### 1. Initial Page Load
- User accesses `src/php/pages/login.php`
- Page includes:
  - `components/form/form_login.php` (login form UI)
  - `src/js/login.js` (client-side logic)
  - Anti-cache headers to prevent browser caching
- Session check: if user already logged in, redirect to home.php

### 2. Form Display & Lockout Check
- JavaScript calls `checkLockoutStatus()` on page load
- AJAX request to `src/php/db/check_lockout.php`
- Server checks session variables:
  - `login_attempts`: number of failed attempts
  - `lock_until`: timestamp when lockout expires
- If locked: UI disabled, countdown timer starts, forgot password link shown
- If not locked: form remains interactive

### 3. User Input & Client Validation
- User enters username and password
- Real-time validation:
  - Empty field checks
  - Input sanitization
- Password visibility toggle available
- Form data saved to sessionStorage for persistence

### 4. Form Submission
- User clicks login button
- Client-side validation runs again
- If validation passes, form submits via AJAX to `src/php/db/db_login.php`

### 5. Server-Side Authentication
**File: `src/php/db/db_login.php`**

#### Database Connection
- Requires `db_connection.php`
- PDO connection with exception handling

#### Input Processing
- Sanitizes username/password from POST data
- Trims whitespace

#### Lockout Logic
- Checks if account is currently locked (`lock_until` > current time)
- If locked, returns `{"status": "locked", "remaining": seconds}`

#### Authentication Attempt
- Queries `signup` table: `SELECT id, username, password FROM signup WHERE username = ?`
- Uses prepared statements for security
- `password_verify()` checks hashed password

#### Success Path
- `session_regenerate_id()` for security
- Sets session variables: `user_id`, `username`
- Resets `login_attempts` to 0
- Returns `{"status": "success"}`

#### Failure Path
- Increments `login_attempts` in session
- Progressive lockout times:
  - 3 attempts: 15 seconds
  - 6 attempts: 30 seconds
  - 9 attempts: 60 seconds
- Returns `{"status": "error", "message": "Invalid username or password"}`

### 6. Client Response Handling
**File: `src/js/login.js`**

#### Success Response
- Clears form inputs
- Removes sessionStorage data
- Redirects to `../pages/home.php`

#### Error Response
- Displays field-specific error messages
- Shows forgot password link if `show_reset` flag present
- Maintains form data in sessionStorage

#### Lockout Response
- Disables form inputs and submit button
- Shows countdown timer
- Applies visual lockout overlay
- Prevents back navigation with history traps

### 7. Lockout Countdown
- Client-side timer updates every second
- Displays remaining time: "Account locked. Try again in MM:SS"
- When countdown reaches 0:
  - Re-enables form inputs
  - Removes overlay
  - Clears lockout session variables

### 8. Forgot Password Integration
- "Forgot Password?" link appears when:
  - Server returns `show_reset: true`
  - Account is locked
- Links to `forgot_pass.php` for password recovery

## Security Features

### Rate Limiting
- Progressive lockout prevents brute force attacks
- Session-based attempt tracking
- Automatic unlock after timeout

### Session Security
- `session_regenerate_id()` on successful login
- HttpOnly and Strict mode cookies (configurable)
- Session data encrypted

### Input Validation
- Server-side sanitization with prepared statements
- Client-side validation for UX
- Password hashing with `password_hash()`

### Anti-Navigation
- History manipulation prevents back/forward during lockout
- Keyboard shortcuts blocked (Alt+Arrow, Backspace)
- Page reload on bfcache restore

## Error Handling

### Network Errors
- AJAX timeout/failure handling
- User-friendly error messages
- Form remains functional

### Session Errors
- Automatic redirect if session expires
- Lockout state preservation across page reloads

### Database Errors
- PDO exceptions caught and logged
- User sees generic error message
- System continues functioning

## User Experience Flow

```
User visits login page
├── Check if already logged in → Redirect to home
└── Display login form
    ├── Check lockout status
    │   ├── If locked → Show countdown, disable form
    │   └── If not locked → Enable form
    └── User submits form
        ├── Client validation fails → Show errors
        └── Client validation passes → Send to server
            ├── Server: Invalid credentials → Increment attempts, show errors
            ├── Server: Account locked → Start countdown
            └── Server: Valid login → Set session, redirect to home
```

## Testing Scenarios

1. **Normal Login**: Valid username/password → Success redirect
2. **Invalid Credentials**: Wrong password → Error message, attempt counter increases
3. **Progressive Lockout**: Multiple failures → Increasing lockout times
4. **Lockout Recovery**: Wait for timeout → Form re-enables
5. **Session Persistence**: Page refresh during lockout → Lockout maintained
6. **Forgot Password**: Lockout triggers → Forgot link appears

## Configuration

- Lockout thresholds: 3, 6, 9 attempts
- Lockout durations: 15s, 30s, 60s
- Session timeout: PHP default (typically 24 minutes)
- Database: MySQL with PDO
- Password hashing: PASSWORD_DEFAULT (bcrypt)

## Files Involved

- `src/php/pages/login.php` - Main login page
- `src/php/db/db_login.php` - Authentication API
- `src/php/db/check_lockout.php` - Lockout status checker
- `src/js/login.js` - Client-side logic
- `src/php/components/form/form_login.php` - Login form HTML
- `mysql/prem_fitness_gym.sql` - Database schema