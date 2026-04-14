<?php
// ============================================================
// LOGOUT — destroys session and sends back to login
// ============================================================
session_start();
session_unset();     // clear all session variables
session_destroy();   // destroy the session

header('Location: login.php');
exit();
?>