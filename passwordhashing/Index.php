<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register</h2>

<form method="POST" action="">
    <input type="password" name="password" placeholder="Enter password" required>
    <button type="submit" name="register">Register</button>
</form>

<?php
include "db.php";

if (isset($_POST['register'])) {
    $password = $_POST['password'];

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database
    $sql = "INSERT INTO users (password) VALUES ('$hashedPassword')";

    if ($conn->query($sql) === TRUE) {
        echo "Registered successfully! Redirecting to login...";
        header("refresh:2; url=login.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

</body>
</html>