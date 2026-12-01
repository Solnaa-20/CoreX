
<?php
include "../config/database.php";

session_start();

$error = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Find the user with this email
    $stmt = mysqli_prepare($conn,
        "SELECT user_id, name, email, password_hash, role
         FROM users WHERE email = ?"
    );

    if ($stmt) {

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
                $error = "Incorrect email or password.";
            }

        } else {
            $error = "Incorrect email or password.";
        }

        mysqli_stmt_close($stmt);

    } else {
        $error = "Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CoreX | Login</title>

    <link rel="stylesheet" href="../assets/css/style.css?v=2">
</head>

<body>

    <div class="auth-container">

        <!-- CoreX Branding -->
        <a href="../index.php" class="auth-brand">
            CoreX
        </a>

        <p class="auth-subtitle">
            Explore. Experiment. Engineer.
        </p>

        <h1>Welcome Back!</h1>

        <p class="auth-description">
            Log in to continue your learning journey.
        </p>

        <!-- Error Message -->
        <?php if (!empty($error)) { ?>
            <div class="auth-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <!-- Login Form -->
        <form method="POST" action="">

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >
            </div>

            <button type="submit" name="login" class="primary-button">
                Login to CoreX
            </button>

        </form>

        <div class="auth-footer">
            <p>Don't have an account?</p>
            <a href="register.php">Create an Account</a>
        </div>

    </div>

</body>
</html>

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
