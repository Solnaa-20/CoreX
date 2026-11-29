
<?php
include "../config/database.php";

$message = "";

if (isset($_POST['register'])) {

    // Get and clean the submitted values
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Check that all fields are filled
    if (empty($name) || empty($email) || empty($password)) {

        $message = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } else {

        // Check whether the email is already registered
        $stmt = mysqli_prepare(
            $conn,
            "SELECT user_id FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {

            $message = "This email is already registered.";

            mysqli_stmt_close($stmt);

        } else {

            mysqli_stmt_close($stmt);

            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert the new user into the database
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO users (name, email, password_hash)
                 VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $name,
                $email,
                $hashedPassword
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "Registration successful! You can now log in.";

            } else {

                $message = "Registration failed. Please try again.";

            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CoreX Registration</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="auth-container">

        <h1>Create an Account</h1>

        <?php if (!empty($message)) { ?>
            <p><?php echo htmlspecialchars($message); ?></p>
        <?php } ?>

        <form method="POST" action="">

            <label for="name">Full Name</label>
            <input
                type="text"
                id="name"
                name="name"
                placeholder="Enter your full name"
                required
            >

            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Create a password"
                required
            >

            <button type="submit" name="register">
                Register
            </button>

        </form>

        <p>
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

        <p>
            <a href="../index.php">Back to Home</a>
        </p>

    </div>

</body>
</html>
