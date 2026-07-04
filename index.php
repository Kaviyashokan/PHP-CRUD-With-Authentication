<?php
session_start();
include "db.php";

if(!isset($_SESSION['username']))
{
    header("Location: login.php");
}

if(isset($_GET['search']))
{
    $search = $_GET['search'];

    $sql = "SELECT * FROM posts
            WHERE title LIKE '%$search%'
            OR content LIKE '%$search%'";
}
else
{
    $sql = "SELECT * FROM posts";
}
$limit = 5;

$page = isset($_GET['page']) ? $_GET['page'] : 1;

$start = ($page - 1) * $limit;

if(isset($_GET['search']) && $_GET['search'] != "")
{
    $search = $_GET['search'];

    $sql = "SELECT * FROM posts
            WHERE title LIKE '%$search%'
            OR content LIKE '%$search%'
            LIMIT $start, $limit";
}
else
{
    $sql = "SELECT * FROM posts
            LIMIT $start, $limit";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Posts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
 <style>

table td{
    vertical-align:top;
}

table td:nth-child(3){
    min-width:300px;
    word-break:break-word;
}

table td:nth-child(5){
    width:160px;
}

</style>   
</head>
<body>
    <div class="container-fluid px-5 mt-5">

<h2 class="text-center text-primary mb-4">
    📋 All Posts
</h2>
<form method="GET" class="mb-3">

<input type="text"
name="search"
class="form-control mb-2"
placeholder="Search by Title or Content"
value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

<input type="submit"
class="btn btn-primary"
value="Search">

</form>



<br>
<div class="table-responsive">
<table class="table table-bordered table-striped table-hover">

<tr>
<th>ID</th>
<th>Title</th>
<th>Content</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php

while($row = $result->fetch_assoc())
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['content']; ?></td>

<td><?php echo $row['created_at']; ?></td>
<td>

<a href="edit.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">
✏️ Edit
</a>

<a href="delete.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this post?')">
🗑️ Delete
</a>

</td>

<?php
}
?>

</table>
</div>
<br>
<?php

$total = $conn->query("SELECT COUNT(*) AS total FROM posts");
$totalRow = $total->fetch_assoc();

$totalPages = ceil($totalRow['total'] / $limit);

echo "<br><br>";

for($i = 1; $i <= $totalPages; $i++)
{
   echo "<a class='btn btn-outline-primary btn-sm me-2' href='index.php?page=$i'>$i</a>";
}
echo "<br><br>";
?>
<a href="dashboard.php" class="btn btn-primary">
⬅ Back to Dashboard
</a>
</div>
</body>
</html>