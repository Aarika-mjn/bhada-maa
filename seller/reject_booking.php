<?php

include("../db.php");

$id=$_GET['id'];

mysqli_query($conn,"
UPDATE bookings
SET status='Rejected'
WHERE id='$id'
");

header("Location: manage_bookings.php");

?>