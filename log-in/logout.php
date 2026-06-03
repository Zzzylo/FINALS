<?php
session_start();
session_unset();     // Remove all session variables
session_destroy();   // Destroy the session completely

// Redirect to your login page
header("Location: login.php"); 
exit();
?>
