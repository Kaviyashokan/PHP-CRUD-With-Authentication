<?php
session_start();
include "db.php";

if(!isset($_SESSION['username']))
{
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['submit']))
{
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO posts(title, content)
            VALUES('$title','$content')";

    if($conn->query($sql))
    {
        $message = "✅ Post Added Successfully!";
    }
    else
    {
        $message = "❌ Error while adding post!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

    body{
        background:linear-gradient(135deg,#4facfe,#00c6fb);
        font-family:Arial, sans-serif;
    }

    .card-box{
        width:550px;
        margin:60px auto;
        background:white;
        padding:30px;
        border-radius:15px;
        box-shadow:0 10px 25px rgba(0,0,0,.2);
    }

    h2{
        text-align:center;
        color:#0d6efd;
        margin-bottom:25px;
    }

    textarea{
        resize:none;
    }

    </style>

</head>

<body>

<div class="card-box">

<h2>📝 Create New Post</h2>

<?php
if($message!="")
{
    echo "<div class='alert alert-success'>$message</div>";
}
?>

<form method="POST">

<div class="mb-3">
<label class="form-label"><b>Title</b></label>
<input type="text" name="title" class="form-control" placeholder="Enter Post Title" required>
</div>

<div class="mb-3">
<label class="form-label"><b>Content</b></label>
<textarea name="content" class="form-control" rows="6" placeholder="Write your content here..." required></textarea>
</div>

<input type="submit" name="submit" value="💾 Save Post" class="btn btn-success w-100">

</form>

<br>

<a href="dashboard.php" class="btn btn-primary w-100">
⬅ Back to Dashboard
</a>

</div>

</body>
</html>