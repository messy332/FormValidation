<?php
/**
 * SIMPLE LOGOUT HANDLER
 * 
 * Purpose: Provides basic logout functionality - destroys all session data
 * Usage: Direct access via URL (../db/db_logout.php)
 * 
 * Functionality:
 * - Completely destroys the user session
 * - Redirects to login page
 * - Simple and clean logout (no lockout preservation)
 * 
 * Note: For lockout-aware logout, use db_login.php?logout=1 instead
 */

// Step 1: Start the session so we can access and modify session data
// Sessions store user information like login status, username, etc.
session_start();        

// Step 2: Completely destroy all session data
// This removes everything: login status, username, shopping cart, etc.
// It's like clearing all memory of the user being logged in
session_destroy();      

// Step 3: Redirect the user back to the login page
// This automatically sends them to login.php after logout
header('Location: ../pages/login.php');  

// Step 4: Stop the script from running any further code
// This ensures nothing else happens after the redirect
exit();
