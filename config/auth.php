<?php
session_start();

// Checks if user is logged in
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}


// Checks if logged in user is an administrator
function checkAdmin() {
    if ($_SESSION['role'] != 'admin') {
        header("Location: dashboard.php");
        exit();
    }
}


// Checks if the logged-in user is a student
function checkStudent() {
    if ($_SESSION['role'] != 'student') {
        header("Location: dashboard.php");
        exit();
    }
}



?>
