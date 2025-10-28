<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Optionally, unset cookies (if you set any login cookies)
// setcookie("your_cookie_name", "", time() - 3600, "/");

// Redirect to login page
header("Location: ../index.php");
exit();
?>
