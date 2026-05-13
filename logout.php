<?php
session_start();

$_SESSION = [];

// Destroy session
session_destroy();

// Redirect to login
header("Location: login.php");
exit();
?>