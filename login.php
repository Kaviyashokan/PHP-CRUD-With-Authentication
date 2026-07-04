<?php
session_start();
include "db.php";

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if($result->num_rows > 0)
    {
        $row = $result->fetch_assoc();

        if(password_verify($password, $row['password']))
        {
            $_SESSION['username'] = $username;
            header("Location: dashboard.php");
            exit();
        }
        else
        {
            echo "<script>alert('Wrong Password!');</script>";
        }
    }
    else
    {
        echo "<script>alert('User Not Found!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
<div class="page-center">
<div class="login-box">

    <h2>🔐 Login</h2>

    <form method="POST">

        <label><b>Username</b></label>
        <input type="text" name="username" placeholder="Enter Username" required>

        <label><b>Password</b></label>
        <input type="password" name="password" placeholder="Enter Password" required>

        <input type="submit" name="login" value="Login">

    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register Here</a>
    </p>

</div>
</div>
</body>
</html>