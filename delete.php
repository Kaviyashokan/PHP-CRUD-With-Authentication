<?php
session_start();
include "db.php";

if(!isset($_SESSION['username']))
{
    header("Location: login.php");
}

$id = $_GET['id'];

$sql = "DELETE FROM posts WHERE id=$id";

if($conn->query($sql))
{
    header("Location: index.php");
}
else
{
    echo "Error deleting post!";
}
?>