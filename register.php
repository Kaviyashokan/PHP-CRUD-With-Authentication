<?php
include "db.php";

if(isset($_POST['register']))
{
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $check = "SELECT * FROM users WHERE username='$username'";
$result = $conn->query($check);

if($result->num_rows > 0)
{
    echo "Username already exists!";
}
else
{

    $sql = "INSERT INTO users(username, password)
            VALUES('$username','$password')";

    if($conn->query($sql))
{
    echo "<script>
    alert('Registration Successful!');
    window.location='login.php';
    </script>";
    exit();
}
    else
    {
        echo "Error!";
    }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="page-center">
<div class="login-box">
<h2>📝 Register</h2>

<form method="POST">

    <label>Username</label>
<input type="text" name="username" placeholder="Enter Username" required>

<label>Password</label>
<input type="password" name="password" placeholder="Enter Password" required>

    <input type="submit" name="register" value="Register">

</form>
<p>
Already have an account?
<a href="login.php">Login Here</a>
</p>
</div>
</div>
</body>
</html>