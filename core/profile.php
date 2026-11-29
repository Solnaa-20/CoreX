
<?php
include "../config/auth.php";
checkLogin();
?>
<!DOCTYPE html>
<html>
<head>
    <title>CoreX Profile</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="profile-container">
        <div class="profile-card">
            <h1>My Profile</h1>

            <p><strong>Full Name:</strong>
                <?php echo htmlspecialchars($_SESSION['name']); ?>
            </p>

            <p><strong>Email:</strong>
                <?php echo htmlspecialchars($_SESSION['email']); ?>
            </p>

            <p><strong>Role:</strong>
                <?php echo htmlspecialchars($_SESSION['role']); ?>
            </p>

            <div class="profile-links">
                <a href="dashboard.php">Back to Dashboard</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

</body>
</html>
