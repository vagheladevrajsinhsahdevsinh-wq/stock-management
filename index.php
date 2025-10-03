<?php
session_start();
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM admin WHERE username='$username' AND password='$password'");
    if ($res->num_rows > 0) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
    } else {
        $error = "Invalid Login";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="body-bg">
<div class="login-box">
    <h2 class="login-heading">Admin Login</h2>
    <form method="post" class="login-form">
        <input type="text" name="username" class="input-field" placeholder="Username" required><br>
        <input type="password" name="password" class="input-field" placeholder="Password" required><br>
        <button type="submit" class="login-btn">Login</button>
        <?php if (isset($error)) echo "<p class='error-msg'>$error</p>"; ?>
    </form>
</div>
</body>
</html>
