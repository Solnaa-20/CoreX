<?php

include "../config/auth.php";

// Clears session variables
session_unset();

// Destroys the session
session_destroy();

// Redirects the user to the login page
header("Location: login.php");
exit();

?>
