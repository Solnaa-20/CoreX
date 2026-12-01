
<?php

session_start();

// Checks if user is logged in
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /CoreX/core/login.php");
        exit();
    }
}

// Checks if logged-in user is an administrator
function checkAdmin() {
    checkLogin();

    if ($_SESSION['role'] !== 'admin') {
        header("Location: /CoreX/core/dashboard.php");
        exit();
    }
}

// Checks if logged-in user is a student
function checkStudent() {
    checkLogin();

    if ($_SESSION['role'] !== 'student') {
        header("Location: /CoreX/core/dashboard.php");
        exit();
    }
}

?>
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Checks if user is logged in
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /CoreX/core/login.php");
        exit();
    }
}

// Checks if logged-in user is an administrator
function checkAdmin() {
    checkLogin();

    if ($_SESSION['role'] !== 'admin') {
        header("Location: /CoreX/core/dashboard.php");
        exit();
    }
}

// Checks if logged-in user is a student
function checkStudent() {
    checkLogin();

    if ($_SESSION['role'] !== 'student') {
        header("Location: /CoreX/core/dashboard.php");
        exit();
    }
}

?>
