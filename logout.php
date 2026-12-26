
<?php
session_start();

// Destroy admin session
session_unset();
session_destroy();

// Prevent browser from showing dashboard after logout
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// Redirect to admin login page
header("Location: login.php");
exit();
?>
