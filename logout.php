<?php
// logout.php - Logout User
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to home page
header("location: index.php");
exit;
?>
