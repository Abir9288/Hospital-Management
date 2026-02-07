<?php
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session
if (session_id() != "" || isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

session_destroy();

// Optional: redirect with a message
header("Location: index.php");
exit();
?>
