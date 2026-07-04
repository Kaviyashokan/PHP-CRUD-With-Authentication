<?php
session_start();

if(!isset($_SESSION['username']))
{
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

    body{
        background:linear-gradient(135deg,#4facfe,#00c6fb);
        font-family:Arial, sans-serif;
    }

    .dashboard{
        width:500px;
        margin:80px auto;
        background:white;
        padding:35px;
        border-radius:15px;
        box-shadow:0 10px 25px rgba(0,0,0,.2);
        text-align:center;
    }

    h2{
        color:#0d6efd;
        margin-bottom:10px;
    }

    .btn{
        width:100%;
        margin-top:15px;
        padding:12px;
        font-size:18px;
    }

    </style>

</head>

<body>

<div class="dashboard">

<h2>👋 Welcome, <?php echo $_SESSION['username']; ?></h2>

<p class="text-success">
<b>Login Successful!</b>
</p>

<a href="create.php" class="btn btn-success">
📝 Create New Post
</a>

<a href="index.php" class="btn btn-primary">
📄 View Posts
</a>

<a href="logout.php" class="btn btn-danger">
🚪 Logout
</a>

</div>

</body>
</html>