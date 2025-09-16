In Writing a path location of the file in the PHP it is necessary
to put DIR 
<!-- Directions that always start from the file’s actual location -->
e.x;<?php require_once __DIR__.'/../components/footer/footer.php' ?> 
unlike to the js and the css that it only used the normal url
cause it is where the browser only understand.
in the __DIR__./components/db/db_connection.php -> It handle the error
the setAttributes but if you notice those in the try(){catch it will get
only the message but not the error}

%20 is the URL-encoded version of a space character.