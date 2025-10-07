# Prem Fitness Gym - Developer README
#
# Last updated: 2025-10-07 13:09 (+08:00)

Table of Contents
- 1) Pathing in PHP and Assets
- 2) Apache Web Server Notes
- 3) Regex Validation Notes
- 4) System Behavior and Navigation Controls (Auth, Lockout, Back Button)
- 5) Recent Changes (2025-09-25)
- 6) Recent Changes (2025-10-07)

## 1) Pathing in PHP and Assets
In Writing a path location of the file in the PHP it is necessary
to put DIR 
<!-- Directions that always start from the file’s actual location -->
{{ ... }}
Cache Control (avoid cached pages and stale JS)
- Headers sent: Cache-Control: no-cache, no-store, must-revalidate; Pragma: no-cache; Expires: 0
- login.php and register.php also include meta equivalents.
- JS files loaded with cache-busting query: ?v=<?php echo time(); ?>

Important File Notes
- login.php: early back-trap + cache headers; loads src/js/login.js?v=timestamp
- register.php: session + lockout redirect; early back-trap; cache headers; loads src/js/register.js?v=timestamp
- login.js: handles form submit, lockout UI, countdown, and strong back-button trapping during lockout
- register.js: handles form submit and directs to Login with window.location.replace()
- db_logout.php: clears session (except lockout), clears storage, sets no-cache, and directs to Login
- home.php: protected, requires session, sets no-cache headers

Testing Checklist
1) From Register, complete registration → should land on Login (Back should NOT return to Register).
2) On Login, trigger lockout → during countdown, Back should NOT leave Login.
3) After Login success → on Home, pressing Back should NOT return to Login.
4) After Logout → landing on Login, pressing Back should NOT return to a protected or previous page.
5) If behavior seems cached, hard refresh (Ctrl+F5) or try Incognito; verify headers and ?v= timestamps in DevTools Network tab.

## 5) Recent Changes (2025-09-25)

- **Login JS fixes and UX hardening**
  - Fixed a syntax issue in `src/js/login.js` where the password visibility toggle block was not properly closed and stray array fragments broke parsing. Defined a proper `images` array used by the slideshow.
  - Re-introduced/cleaned helper functions: `saveFormInputs()`, `restoreFormInputs()`, and `clearFormInputs()`; ensured `startCountdown()` and other helpers are correctly scoped within `DOMContentLoaded`.
  - During lockout, the username and password fields now visibly reflect a disabled state: inputs are blurred, the text caret (typing cursor) is hidden via `caretColor: transparent`, and the mouse cursor shows `not-allowed`. After the countdown, caret and cursor are restored and inputs re-enabled.
  - Kept strong back-button trapping active during lockout to prevent navigation away from the login page.

- **Register JS password toggles**
  - Updated `src/js/register.js` so each eye icon controls its own field independently: the first eye toggles `#password` and the second toggles `#re_password`.
  - Current markup uses two elements with the same `id="togglePassword"`. The script now safely binds both instances by order. Recommendation: refactor to use unique IDs or a shared class (e.g., `.togglePassword`).

- **General notes**
  - Redirects continue to use `window.location.replace()` to keep Register/Login out of browser history.
  - History/cache prevention measures remain in place as documented in section 4.

- **Quick test plan for these changes**
  1) On Register, click each eye icon to confirm each field toggles independently and the corresponding icon updates.
  2) On Login, enter wrong credentials until lockout: verify inputs are disabled, caret is hidden, and cursor shows not-allowed; countdown updates; Back does not leave the page.
  3) After countdown completes, verify inputs are re-enabled, caret is visible on focus, and cursor is `text` again.
  4) Successful login redirects to Home without keeping Login in history; Back should not return to Login.

## 6) Recent Changes (2025-10-07)

- **Password Reset: session-based flow wiring**
  - `src/php/db/db_forgot_pass.php` authenticates any of three security answers and sets `$_SESSION['user_id']` on success.
  - `src/php/db/db_change_pass.php` now requires that session `user_id`, validates inputs, and updates the existing user’s password instead of inserting a new row.
  - Prevents reuse of the current password for that user; removed cross-user duplicate password scan.
  - Returns structured JSON; on success the front-end redirects to Login using `window.location.replace()`.

- **Change Password page fixes**
  - `src/js/change_pass.js`: fixed eye-toggle targets to match form IDs `#password` and `#re-password`.
  - `src/php/pages/change_pass.php`: corrected include paths for navbar/footer and removed duplicate script include (now loaded once via `defer`).

- **Testing checklist (reset flow)**
  1) From `forgot_pass.php`, submit valid answers to set session `user_id`.
  2) Navigate to `change_pass.php`, enter a strong password (>=8, upper/lower/number/special) and confirmation.
  3) Submitting should return success and redirect to `login.php` via `window.location.replace()`.
  4) Attempting to access `change_pass.php` without a valid session should return an error: "Unauthorized or session expired. Please re-verify via Forgot Password."