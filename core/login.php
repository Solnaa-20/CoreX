
<?php
include "../config/database.php";

session_start();

if (isset($_POST['login'])) {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Find the user with this email
    $stmt = mysqli_prepare($conn,
        "SELECT user_id, name, email, password_hash, role
         FROM users WHERE email = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        // Verify the password
        if (password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);

            // Store user information in the session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit();

        } else {
            echo "Incorrect email or password.";
        }

    } else {
        echo "Incorrect email or password.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CoreX Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="auth-container">

    <h1>Login to CoreX</h1>

    <form method="POST" action="">

        <label>Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Password:</label>
        <input type="password" name="password" required>

        <br><br>

        <button type="submit" name="login">Login</button>

    </form>
</div>

</body>
</html>
