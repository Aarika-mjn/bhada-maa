<?php
session_start();
include("../db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
    margin:0;
}

.sidebar{
    width:250px;
    height:100vh;
    background:#1A3A4A;
    position:fixed;
    padding-top:20px;
}

.sidebar a{
    display:block;
    color:white;
    padding:15px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#2E5567;
}

.content{
    margin-left:260px;
    padding:20px;
}

table{
    width:100%;
    background:white;
    border-collapse:collapse;
}

th,td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

.status-pending{
    color:orange;
    font-weight:bold;
}

.status-approved{
    color:green;
    font-weight:bold;
}

.status-rejected{
    color:red;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="sidebar">

    <h2 style="color:white;text-align:center;">Buyer Panel</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="my_bookings.php">My Bookings</a>
    <a href="../browse_items.php">Browse Items</a>
    <!-- profile removed -->
    <a href="../logout.php">Logout</a>

</div>

<div class="content">

    <h1>My Bookings</h1>

    <table>

    <tr>
    <th>Item</th>
    <th>Start Date</th>
    <th>End Date</th>
    <th>Total Price</th>
    <th>Status</th>
    </tr>

    <?php

    $query = mysqli_query($conn, "SELECT bookings.*, items.title FROM bookings JOIN items ON bookings.item_id = items.id WHERE bookings.buyer_id = '$user_id' ORDER BY bookings.id DESC");

    while($row = mysqli_fetch_assoc($query)){
    ?>

    <tr>

    <td>
    <?php echo htmlspecialchars($row['title']); ?>
    </td>

    <td>
    <?php echo htmlspecialchars($row['start_date']); ?>
    </td>

    <td>
    <?php echo htmlspecialchars($row['end_date']); ?>
    </td>

    <td>
    Rs <?php echo htmlspecialchars($row['total_price']); ?>
    </td>

    <td>

    <?php

    $status = strtolower($row['status']);

    echo "<span class='status-".htmlspecialchars($status)."'>".htmlspecialchars($row['status'])."</span>";

    ?>

    </td>

    </tr>

    <?php
    }
    ?>

    </table>



</div>

</body>
</html>