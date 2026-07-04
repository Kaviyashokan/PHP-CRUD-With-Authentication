<?php
session_start();
include "db.php";

if(!isset($_SESSION['username']))
{
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM posts WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$message = "";

if(isset($_POST['update']))
{
    $title = $_POST['title'];
    $content = $_POST['content'];

    $update = "UPDATE posts SET 
               title='$title', 
               content='$content' 
               WHERE id=$id";

    if($conn->query($update))
    {
        header("Location: index.php");
        exit();
    }
    else
    {
        $message = "❌ Update Failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body{
        background:linear-gradient(135deg,#4facfe,#00c6fb);
        font-family:Arial;
        display:flex;
        justify-content:center;
        align-items:center;
        height:100vh;
    }

    .card-box{
        width:550px;
        background:white;
        padding:30px;
        border-radius:15px;
        box-shadow:0 10px 25px rgba(0,0,0,0.2);
    }

    h2{
        text-align:center;
        color:#0d6efd;
        margin-bottom:20px;
    }
    </style>

</head>

<body>

<div class="card-box">

<h2>✏️ Edit Post</h2>

<?php
if($message!="")
{
    echo "<div class='alert alert-danger'>$message</div>";
}
?>

<form method="POST">

<div class="mb-3">
<label class="form-label">Title</label>
<input type="text" name="title" class="form-control" value="<?php echo $row['title']; ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Content</label>
<textarea name="content" class="form-control" rows="6" required><?php echo $row['content']; ?></textarea>
</div>

<input type="submit" name="update" value="💾 Update Post" class="btn btn-success w-100">

</form>

<br>

<a href="index.php" class="btn btn-primary w-100">
⬅ Back to Posts
</a>

</div>

</body>
</html>