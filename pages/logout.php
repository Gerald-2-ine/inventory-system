<!-- logout.php placeholder -->
<?php
session_start();
session_unset();
session_destroy();

// Redirect with a success message
header("Location: login.php?message=You have logged out successfully");
exit();
?>
