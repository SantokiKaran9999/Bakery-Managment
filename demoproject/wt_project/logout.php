<?php
session_start();

// Destroy all session variables
$_SESSION = [];
session_destroy();

// Redirect to login page (or home page)
header("Location: login.php?logout=success");
exit();
