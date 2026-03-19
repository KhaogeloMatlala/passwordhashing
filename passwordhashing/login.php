<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<form method="POST" action="">
    <input type="password" name="password" placeholder="Enter password" required>
    <button type="submit" name="login">Login</button>
</form>

<?php
include "db.php";

if (isset($_POST['login'])) {
    $password = $_POST['password'];

    // Get the latest stored password
    $sql = "SELECT * FROM users ORDER BY id DESC LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $hashedPassword = $row['password'];

        // Verify password
        if (password_verify($password, $hashedPassword)) {
            echo "<h3 style='color:green;'>Login Successful ✅</h3>";
        } else {
            echo "<h3 style='color:red;'>Incorrect Password ❌</h3>";
        }
    } else {
        echo "No users found!";
    }
}
?>

</body>
</html>