
<?php

include "../config/auth.php";

// Making sure the user is logged in
checkLogin();

?>

<!DOCTYPE html>
<html>
<head>
    <title>CoreX Dashboard</title>
</head>
<body>

    <h1>Welcome to CoreX!</h1>

    <h2>
        Hello, <?php echo htmlspecialchars($_SESSION['name']); ?>!
    </h2>

    <p>You have successfully logged in.</p>

</body>
</html>
