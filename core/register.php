
<?php
include "../config/database.php";

$message = "";
$messageType = "";

if (isset($_POST['register'])) {

    // Get and clean submitted values
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate fields
    if (empty($name) || empty($email) || empty($password)) {

        $message = "Please fill in all fields.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    } else {

        // Check whether email already exists
        $stmt = mysqli_prepare(
            $conn,
            "SELECT user_id FROM users WHERE email = ?"
        );

        if (!$stmt) {
            $message = "Something went wrong. Please try again.";
            $messageType = "error";
        } else {

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {

                $message = "This email is already registered.";
                $messageType = "error";

                mysqli_stmt_close($stmt);

            } else {

                mysqli_stmt_close($stmt);

                // Hash password
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Insert new user
                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO users (name, email, password_hash)
                     VALUES (?, ?, ?)"
                );

                if ($stmt) {

                    mysqli_stmt_bind_param(
                        $stmt,
                        "sss",
                        $name,
                        $email,
                        $hashedPassword
                    );

                    if (mysqli_stmt_execute($stmt)) {

                        $message = "Registration successful! You can now log in.";
                        $messageType = "success";

                    } else {

                        $message = "Registration failed. Please try again.";
                        $messageType = "error";

                    }

                    mysqli_stmt_close($stmt);

                } else {

                    $message = "Something went wrong. Please try again.";
                    $messageType = "error";

                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CoreX | Create Account</title>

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

        <h1>Create an Account</h1>

        <p class="auth-description">
            Join CoreX and begin your interactive learning journey.
        </p>

        <!-- Registration Message -->
        <?php if (!empty($message)) { ?>

            <div class="auth-message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <!-- Registration Form -->
        <form method="POST" action="">

            <div class="form-group">

                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    required
                >

            </div>

            <button type="submit" name="register" class="primary-button">
                Create Account
            </button>

        </form>

        <!-- Login Link -->
        <div class="auth-footer">

            <p>Already have an account?</p>

            <a href="login.php">Login here</a>

            <p style="margin-top: 18px;">
                <a href="../index.php">← Back to Home</a>
            </p>

        </div>

    </div>

</body>
</html>
