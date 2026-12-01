
<?php

include "../config/auth.php";

// Make sure the user is logged in
checkLogin();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoreX | Dashboard</title>

    <!-- Shared stylesheet -->
    <link rel="stylesheet" href="../assets/css/style.css?v=2">
</head>

<body>

    <div class="dashboard-container">

        <!-- Top Navigation -->
        <nav class="dashboard-nav">

            <a href="../index.php" class="dashboard-logo">
                Core<span>X</span>
            </a>

            <div class="dashboard-nav-links">
                <a href="profile.php">My Profile</a>

                <?php if ($_SESSION['role'] == 'admin') { ?>
                    <a href="admin.php">Admin Dashboard</a>
                <?php } ?>

                <a href="logout.php" class="logout-link">Logout</a>
            </div>

        </nav>

        <!-- Welcome Banner -->
        <section class="welcome-card">

            <div class="welcome-content">

                <span class="welcome-label">YOUR LEARNING SPACE</span>

                <h1>
                    Welcome back,
                    <?php echo htmlspecialchars($_SESSION['name']); ?>!
                </h1>

                <p>
                    Explore. Experiment. Engineer.
                    <br>
                    Choose a laboratory and start exploring new ideas.
                </p>

                <a href="../modules/logiclab/logiclab.php"
                   class="primary-button">
                    Start Exploring
                </a>

            </div>

            <div class="welcome-decoration">
                <span>CoreX</span>
                <div class="decoration-line"></div>
                <p>Learn by doing.</p>
            </div>

        </section>

        <!-- Learning Modules -->
        <section class="modules-section">

            <div class="section-heading">

                <div>
                    <span class="section-label">DISCOVER AND LEARN</span>
                    <h2>Your Learning Modules</h2>
                </div>

                <p>Choose where you want to begin.</p>

            </div>

            <div class="modules-grid">

                <!-- LogicLab -->
                <a href="../modules/logiclab/logiclab.php"
                   class="dashboard-card module-card logic-card">

                    <div class="module-icon">⚡</div>

                    <h3>LogicLab</h3>

                    <p>
                        Build logic circuits, explore gates
                        and discover how digital systems work.
                    </p>

                    <span class="module-link">Explore Lab →</span>

                </a>

                <!-- CipherLab -->
                <a href="../modules/cipherlab/cipherlab.php"
                   class="dashboard-card module-card cipher-card">

                    <div class="module-icon">🔐</div>

                    <h3>CipherLab</h3>

                    <p>
                        Discover encryption and decryption
                        through interactive cipher experiments.
                    </p>

                    <span class="module-link">Explore Lab →</span>

                </a>

                <!-- AlgoLab -->
                <a href="../modules/algolab/algolab.php"
                   class="dashboard-card module-card algo-card">

                    <div class="module-icon">📊</div>

                    <h3>AlgoLab</h3>

                    <p>
                        Visualise sorting and searching algorithms
                        and explore how they work.
                    </p>

                    <span class="module-link">Explore Lab →</span>

                </a>

                <!-- Challenge Arena -->
                <a href="../modules/challenges/challenges.php"
                   class="dashboard-card module-card challenge-card">

                    <div class="module-icon">🏆</div>

                    <h3>Challenge Arena</h3>

                    <p>
                        Put your knowledge to the test
                        and take on interactive challenges.
                    </p>

                    <span class="module-link">View Challenges →</span>

                </a>

            </div>

        </section>

        <!-- Dashboard Footer -->
        <footer class="dashboard-footer">

            <p>CoreX – Interactive Technology Workshop</p>

            <span>Explore. Experiment. Engineer.</span>

        </footer>

    </div>

</body>
</html>
