<?php
session_start();
include("../db.php");

$id=$_GET['id'];

mysqli_query($conn,"
DELETE FROM items
WHERE id='$id'
");

header("Location: my_items.php");
?>