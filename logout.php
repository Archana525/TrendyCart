<?php
session_start();
$_SESSION = array(); // Clear memory arrays
session_destroy();   // Destroy the session cookie validation token
header("Location: login.php");
exit;