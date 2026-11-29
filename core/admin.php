<?php

include "../config/auth.php";

// Makes sure amins can access this page
checkAdmin();

?>
<!DOCTYPE html>
<html>
<head>
    <title>CoreX Admin Dashboard</title>
</head>
<body>

    <h1>CoreX Admin Dashboard</h1>

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>

    <p>You are logged in as an administrator.</p>

    <h3>Administration</h3>

    <ul>
        <li>User Management</li>
        <li>Challenge Management</li>
    </ul>

    <a href="dashboard.php">Back to Dashboard</a>

    <br><br>

    <a href="logout.php">Logout</a>

</body>
</html>