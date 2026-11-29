
<?php

include "../config/auth.php";

// Make sure the user is logged in
checkLogin();

?>

<!DOCTYPE html>
<html>
<head>
    <title>CoreX Profile</title>
</head>
<body>

    <h1>My Profile</h1>

    <p>
        <strong>Full Name:</strong>
        <?php echo htmlspecialchars($_SESSION['name']); ?>
    </p>

    <p>
        <strong>Email:</strong>
        <?php echo htmlspecialchars($_SESSION['email']); ?>
    </p>

    <p>
        <strong>Role:</strong>
        <?php echo htmlspecialchars($_SESSION['role']); ?>
    </p>

    <a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
