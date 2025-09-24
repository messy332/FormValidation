# Prem Fitness Gym - Developer README
#
# Last updated: 2025-09-24 14:40 (+08:00)

Table of Contents
- 1) Pathing in PHP and Assets
- 2) Apache Web Server Notes
- 3) Regex Validation Notes
- 4) System Behavior and Navigation Controls (Auth, Lockout, Back Button)

## 1) Pathing in PHP and Assets
In Writing a path location of the file in the PHP it is necessary
to put DIR 
<!-- Directions that always start from the file’s actual location -->
e.x;<?php require_once __DIR__.'/../components/footer/footer.php' ?> 
unlike to the js and the css that it only used the normal url
cause it is where the browser only understand.
in the __DIR__./components/db/db_connection.php -> It handle the error
the setAttributes but if you notice those in the try(){catch it will get
only the message but not the error}

## 2) Apache Web Server Notes
Apache web server configuration - found in .htaccess files or Apache virtual host configurations. 
restricts access to JavaScript files (.js) 
<FilesMatch "\.js$"> - applies to all files that end with .js
<If "%{HTTP_REFERER} =~ m#^http://localhost/Prem Fitness Gym/#"> - This checks if the HTTP referer header matches a specific pattern:
%{HTTP_REFERER} gets the referer header (the page that linked to this resource)
=~ m#...# uses regex matching
^http://localhost/Prem Fitness Gym/# means the referer must start with exactly "http://localhost/Prem Fitness Gym/"
Require all granted - If the referer condition is met, allow access to the JavaScript file
Require all denied - For all other cases (different referer or no referer), deny access to JavaScript files
</FilesMatch> - Closes the FilesMatch directive
What this accomplishes:
This is hotlinking protection - only that specific localhost site can load the JS files, everyone else gets denied access.
%20 is the URL-encoded version of a space character.

## 3) Regex Validation Notes
/^ - Pattern delimiter and start anchor
/ - Regex delimiter (starts the pattern)
^ - Anchors to the beginning of the string
2. (?!.*([a-zA-Z])\1{2}) - Negative lookahead (prevention rule)
(?!...) - Negative lookahead assertion (fails if the pattern inside matches)
.* - Match any characters (zero or more)
([a-zA-Z]) - Capture group 1: any single letter (upper or lowercase)
\1{2} - The same captured letter repeated exactly 2 more times
Combined meaning: "Fail if anywhere in the string there's any letter repeated 3+ times consecutively"
3. [A-Z] - First character requirement
Must be exactly one uppercase letter (A-Z)
4. [a-z]* - Remaining characters
[a-z] - Any lowercase letter
* - Zero or more occurrences
Meaning: Can have zero or more lowercase letters after the first uppercase
5. $/ - End anchor and pattern delimiter
$ - Anchors to the end of the string
/ - Regex delimiter (ends the pattern)

1. /^ - Pattern delimiter and start anchor
/ - Regex delimiter (starts the pattern)
^ - Anchors to the beginning of the string
2. (?!.*(.)\1{2}) - Negative lookahead (prevention rule)
(?!...) - Negative lookahead assertion (fails if the pattern inside matches)
.* - Match any characters (zero or more)
(.) - Capture group 1: any single character (letter, number, or special char)
\1{2} - The same captured character repeated exactly 2 more times
Combined meaning: "Fail if anywhere in the string there's ANY character repeated 3+ times consecutively"
3. [a-zA-Z0-9._%+\-]+ - Email username part
[a-zA-Z0-9._%+\-] - Character class allowing:
a-zA-Z - Any uppercase or lowercase letter
0-9 - Any digit
. - Dot/period
_ - Underscore
% - Percent sign
+ - Plus sign
\- - Hyphen (escaped to avoid range interpretation)
+ - One or more of these characters required
4. @gmail - Literal text
Must contain exactly "@gmail"
5. \.com - Domain ending
\. - Escaped dot (literal period, not "any character")
com - Literal "com"
6. $/ - End anchor and pattern delimiter
$ - Anchors to the end of the string
/ - Regex delimiter (ends the pattern)

^ … $ → match the whole string.
(?!.*([A-Za-z])\1{2}) → no same letter repeated 3 times in a row (works for aaa, BBB, etc.).
[A-Za-z0-9\- ]+ → only letters, numbers, dash, and space are allowed.

^ - Start of string
(?!.*\s{2}) - Negative lookahead: no double spaces anywhere
(?!.*[A-Za-z]) - Negative lookahead: no letters anywhere
[0-9]+ - One or more digits only
$ - End of string

## 4) System Behavior and Navigation Controls (Auth, Lockout, Back Button)

Overview
- This application has Login, Register, and a protected Home page.
- It implements a lockout after repeated failed logins and prevents using the browser back button to return to restricted pages.

Key Pages and Scripts
- login page: src/php/pages/login.php
- register page: src/php/pages/register.php
- home (protected): src/php/pages/home.php
- login JS: src/js/login.js
- register JS: src/js/register.js
- logout handler: src/php/db/db_logout.php
- lockout status endpoint: src/php/db/check_lockout.php

Authentication Flow
1) Register
   - On success, redirects to Login using window.location.replace() to avoid keeping Register in browser history.
2) Login
   - On success, redirects to Home using window.location.replace() to avoid keeping Login in history.
3) Home (protected)
   - Requires session (username). If missing, immediately directs to Login.

Lockout (Failed Login Attempts)
- Session keys: $_SESSION['login_attempts'] and $_SESSION['lock_until'].
- src/php/db/check_lockout.php reports status and remaining seconds.
- When locked on Login page, UI is disabled and a countdown is shown.
- During lockout, a strong back-button trap keeps the user on Login even if Back is pressed.

Back Navigation Prevention
Client-side
- Early inline scripts in login.php and register.php push/replace history and trap popstate to block back navigation.
- login.js enables a stronger trap during lockout to prevent leaving Login.
- register.js uses window.location.replace() on success so Register is not left in the history stack.
Server-side
- register.php: starts session and, if lockout active (time() < $_SESSION['lock_until']), directs to login.php.
- home.php: sends no-cache headers so going Back won’t show cached protected content.
- db_logout.php: clears session (preserving lockout counters), sets no-cache headers, clears storage, and directs to Login.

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