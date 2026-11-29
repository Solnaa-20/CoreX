
<?php

include "../config/auth.php";

// Make sure the user is logged in
checkLogin();

?>

<!DOCTYPE html>
<html>
<head>
    <title>CoreX Dashboard</title>
</head>
<body>

    <h1>Welcome to CoreX!</h1>
    <h3>Navigation</h3>

<ul>
    <li><a href="../modules/logiclab/logiclab.php">LogicLab</a></li>

    <li><a href="../modules/cipherlab/cipherlab.php">CipherLab</a></li>

    <li><a href="../modules/algolab/algolab.php">AlgoLab</a></li>

    <li><a href="../modules/challenges/challenges.php">Challenge Arena</a></li>
        <li><a href="profile.php">My Profile</a></li>


<?php if ($_SESSION['role'] == 'admin') { ?>
    <li><a href="admin.php">Admin Dashboard</a></li>
<?php } ?>

    <li><a href="logout.php">Logout</a></li>
</ul>

    <h2>
        Hello, <?php echo htmlspecialchars($_SESSION['name']); ?>!
    </h2>

    <p>You have successfully logged in.</p>
    <br>
    <a href="logout.php">Logout</a>

</body>
</html>
