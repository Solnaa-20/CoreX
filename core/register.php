<?php
include "../config/database.php";

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];


    if (empty($name) || empty($email) || empty($password)) {
    echo "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Please enter a valid email address.";

    } else {

    $stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email = ?");

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    mysqli_stmt_store_result($stmt);

   if (mysqli_stmt_num_rows($stmt) > 0) {
    echo "This email is already registered.";
    mysqli_stmt_close($stmt);

} else {

    mysqli_stmt_close($stmt);

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user details into the database
    $stmt = mysqli_prepare($conn,
        "INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashedPassword);

    if (mysqli_stmt_execute($stmt)) {
        echo "Registration successful!";
    } else {
        echo "Registration failed. Please try again.";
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
</head>
<body>

    <div class="auth-container">

    <h1>Login to CoreX</h1>

    <form method="POST" action="">

    <h1>Create an Account</h1>

        <label>Full Name:</label>
        <input type="text" name="name" required>

        <br><br>

        <label>Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Password:</label>
        <input type="password" name="password" required>

        <br><br>

        <button type="submit" name="register">Register</button>

    </form>
</div>

</body>
</html>
