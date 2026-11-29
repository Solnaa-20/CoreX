
<?php

include "../config/auth.php";
include "../config/database.php";

// Only admins can access this page
checkAdmin();

// Retrieve all registered users
$sql = "SELECT user_id, name, email, role, created_at FROM users";
$result = mysqli_query($conn, $sql);

// Count number of registered users
$countQuery = "SELECT COUNT(*) AS total_users FROM users";
$countResult = mysqli_query($conn, $countQuery);
$userCount = mysqli_fetch_assoc($countResult);

// Retrieve all challenges
$challengeQuery = "SELECT * FROM challenges";
$challengeResult = mysqli_query($conn, $challengeQuery);

?>

<!DOCTYPE html>
<html>
<head>
    <title>CoreX Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="admin-container">
    <h1>CoreX Admin Dashboard</h1>

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>

    <p>You are logged in as an administrator.</p>

    <h3>Registered Users</h3>
<p>
    Total Registered Users:
    <?php echo $userCount['total_users']; ?>
</p>

    <table border="1" cellpadding="8">
        <tr>
            <th>User ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Date Registered</th>
        </tr>

        <?php while ($user = mysqli_fetch_assoc($result)) { ?>

            <tr>
                <td><?php echo $user['user_id']; ?></td>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td><?php echo htmlspecialchars($user['role']); ?></td>
                <td><?php echo $user['created_at']; ?></td>
            </tr>

        <?php } ?>

    </table>


<h3>Challenge Management</h3>
<p>
    <a href="#">Manage Challenges</a>
</p>

<table border="1" cellpadding="8">
    <tr>
        <th>Challenge ID</th>
        <th>Title</th>
        <th>Lab Type</th>
        <th>Difficulty</th>
        <th>Points</th>
        <th>Status</th>
    </tr>

    <?php while ($challenge = mysqli_fetch_assoc($challengeResult)) { ?>

        <tr>
            <td><?php echo $challenge['challenge_id']; ?></td>
            <td><?php echo htmlspecialchars($challenge['title']); ?></td>
            <td><?php echo htmlspecialchars($challenge['lab_type']); ?></td>
            <td><?php echo htmlspecialchars($challenge['difficulty']); ?></td>
            <td><?php echo $challenge['points']; ?></td>
            <td><?php echo $challenge['is_active'] ? 'Active' : 'Inactive'; ?></td>
        </tr>

    <?php } ?>

</table>


    <br>

    <a href="dashboard.php">Back to Dashboard</a>

    <br><br>

    <a href="logout.php">Logout</a>
    </div>

</body>
</html>
