<?php
session_start();
// Destroy the session to logout the user
session_unset();
session_destroy();
// Redirecting the page after logout
header('Location: ../pages/register.php');
exit();
?>