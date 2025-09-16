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