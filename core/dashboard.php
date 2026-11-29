
<?php

include "../config/auth.php";

// Make sure the user is logged in
checkLogin();

?>

<!DOCTYPE html>
<html>
<head>
    <title>CoreX Dashboard</title>

    <!-- Connect the shared CSS file -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="dashboard-container">

        <!-- Welcome Section -->
        <div class="welcome-card">

            <h1>Welcome to CoreX!</h1>

            <h2>
                Hello, <?php echo htmlspecialchars($_SESSION['name']); ?>!
            </h2>

            <p>You have successfully logged in.</p>

        </div>


        <!-- Learning Modules Section -->
        <div class="dashboard-card">

            <h3>Learning Modules</h3>

            <ul>
                <li>
                    <a href="../modules/logiclab/logiclab.php">
                        LogicLab
                    </a>
                </li>

                <li>
                    <a href="../modules/cipherlab/cipherlab.php">
                        CipherLab
                    </a>
                </li>

                <li>
                    <a href="../modules/algolab/algolab.php">
                        AlgoLab
                    </a>
                </li>

                <li>
                    <a href="../modules/challenges/challenges.php">
                        Challenge Arena
                    </a>
                </li>
            </ul>

        </div>


        <!-- Navigation Section -->
        <div class="dashboard-card">

            <h3>Navigation</h3>

            <ul>

                <li>
                    <a href="profile.php">My Profile</a>
                </li>

                <?php if ($_SESSION['role'] == 'admin') { ?>

                    <li>
                        <a href="admin.php">Admin Dashboard</a>
                    </li>

                <?php } ?>

                <li>
                    <a href="logout.php">Logout</a>
                </li>

            </ul>

        </div>

    </div>

</body>
</html>
