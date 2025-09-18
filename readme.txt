In Writing a path location of the file in the PHP it is necessary
to put DIR 
<!-- Directions that always start from the file’s actual location -->
e.x;<?php require_once __DIR__.'/../components/footer/footer.php' ?> 
unlike to the js and the css that it only used the normal url
cause it is where the browser only understand.
in the __DIR__./components/db/db_connection.php -> It handle the error
the setAttributes but if you notice those in the try(){catch it will get
only the message but not the error}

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
(?!.*\s{2}) → no double spaces.
(?!.*([A-Za-z])\1{2}) → no same letter repeated 3 times in a row (works for aaa, BBB, etc.).
[A-Za-z0-9\- ]+ → only letters, numbers, dash, and space are allowed.

^ - Start of string
(?!.*\s{2}) - Negative lookahead: no double spaces anywhere
(?!.*[A-Za-z]) - Negative lookahead: no letters anywhere
[0-9]+ - One or more digits only
$ - End of string