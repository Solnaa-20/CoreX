
<?php

include "../config/auth.php";
include "../config/database.php";

// Only admins can access this page
checkAdmin();

// Retrieve all registered users
$sql = "SELECT user_id, name, email, role, created_at FROM users ORDER BY user_id DESC";
$result = mysqli_query($conn, $sql);

// Count registered users
$countQuery = "SELECT COUNT(*) AS total_users FROM users";
$countResult = mysqli_query($conn, $countQuery);
$userCount = mysqli_fetch_assoc($countResult);

// Retrieve all challenges
$challengeQuery = "SELECT * FROM challenges ORDER BY challenge_id DESC";
$challengeResult = mysqli_query($conn, $challengeQuery);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CoreX | Admin Dashboard</title>

    <link rel="stylesheet" href="../assets/css/style.css?v=2">
</head>

<body>

    <div class="admin-container">

        <!-- Navigation -->
        <nav class="admin-nav">

            <a href="../index.php" class="dashboard-logo">
                Core<span>X</span>
            </a>

            <div class="admin-nav-links">
                <a href="dashboard.php">Student Dashboard</a>
                <a href="profile.php">My Profile</a>
                <a href="logout.php" class="logout-link">Logout</a>
            </div>

        </nav>

        <!-- Welcome Banner -->
        <section class="admin-welcome">

            <div>
                <span class="section-label">COREX MANAGEMENT</span>

                <h1>Admin Dashboard</h1>

                <p>
                    Welcome back,
                    <?php echo htmlspecialchars($_SESSION['name']); ?>!
                </p>

                <p class="admin-welcome-description">
                    Manage users and oversee learning challenges across CoreX.
                </p>
            </div>

            <div class="admin-welcome-logo">
                CoreX
            </div>

        </section>

        <!-- Summary -->
        <section class="admin-summary">

            <div class="admin-stat-card">
                <span class="admin-stat-icon">👥</span>

                <div>
                    <p>Total Registered Users</p>

                    <h2>
                        <?php echo (int)$userCount['total_users']; ?>
                    </h2>
                </div>
            </div>

        </section>

        <!-- Registered Users -->
        <section class="admin-section">

            <div class="admin-section-heading">
                <div>
                    <span class="section-label">USER MANAGEMENT</span>
                    <h2>Registered Users</h2>
                </div>
            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Date Registered</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                            <?php while ($user = mysqli_fetch_assoc($result)) { ?>

                                <tr>
                                    <td>
                                        <?php echo (int)$user['user_id']; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($user['name']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($user['email']); ?>
                                    </td>

                                    <td>
                                        <span class="role-badge">
                                            <?php echo htmlspecialchars($user['role']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($user['created_at']); ?>
                                    </td>
                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="5" class="empty-table">
                                    No registered users found.
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- Challenge Management -->
        <section class="admin-section">

            <div class="admin-section-heading">
                <div>
                    <span class="section-label">CHALLENGE OVERVIEW</span>
                    <h2>Challenge Management</h2>
                </div>

                <a href="../modules/challenges/challenges.php"
                   class="admin-action-button">
                    View Challenges →
                </a>
            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>Challenge ID</th>
                            <th>Title</th>
                            <th>Lab Type</th>
                            <th>Difficulty</th>
                            <th>Points</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($challengeResult && mysqli_num_rows($challengeResult) > 0) { ?>

                            <?php while ($challenge = mysqli_fetch_assoc($challengeResult)) { ?>

                                <tr>
                                    <td>
                                        <?php echo (int)$challenge['challenge_id']; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($challenge['title']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($challenge['lab_type']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($challenge['difficulty']); ?>
                                    </td>

                                    <td>
                                        <?php echo (int)$challenge['points']; ?>
                                    </td>

                                    <td>
                                        <?php if ($challenge['is_active']) { ?>

                                            <span class="status-badge active">
                                                Active
                                            </span>

                                        <?php } else { ?>

                                            <span class="status-badge inactive">
                                                Inactive
                                            </span>

                                        <?php } ?>
                                    </td>
                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="6" class="empty-table">
                                    No challenges found.
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- Footer -->
        <footer class="dashboard-footer">

            <p>CoreX – Interactive Technology Workshop</p>

            <span>Explore. Experiment. Engineer.</span>

        </footer>

    </div>

</body>
</html>
