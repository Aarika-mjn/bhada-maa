<?php

session_start();
include("../db.php");

// Block non-admins
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../login.php");
    exit;
}
/*
Optional admin check

if($_SESSION['role'] != 'admin')
{
    header("Location: ../index.php");
}
*/

$totalUsers = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM users")
);

$totalItems = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM items")
);

$totalBookings = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM bookings")
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

.container{
    width:90%;
    margin:auto;
}

.cards{
    display:flex;
    gap:20px;
}

.card{
    background:white;
    width:250px;
    padding:20px;
    border-radius:10px;
    box-shadow:0px 0px 10px #ddd;
}

table{
    width:100%;
    background:white;
    margin-top:30px;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #ddd;
    padding:10px;
}

</style>

</head>

<body>

<div class="container">

    <style>
    body{margin:0;padding-top:64px;font-family:Arial;background:#f4f4f4}
    </style>

    <nav style="background:#f8f5f5;color:#333;padding:12px 20px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 2px 6px rgba(0,0,0,0.08);position:fixed;top:0;left:0;right:0;width:100%;z-index:1100;">
        <div style="display:flex;align-items:center;gap:12px;">
            <a href="../index.php" class="logo"><img src="../uploads/Logo.png" width="140" alt="Logo"></a>
        </div>

        <div style="flex:1;display:flex;justify-content:center;font-weight:600;color:#24333b;">Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? 'Admin'); ?></div>

        <div style="display:flex;gap:100px;align-items:center;  margin-right: 50px;">
            <a href="../logout.php" style="background:#1A3A4A;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none; margin-left:20px;">Logout</a>
        </div>
    </nav>

<h1>Admin Dashboard</h1>

<div class="cards">

<div class="card">
<h2><?php echo $totalUsers; ?></h2>
<p>Total Users</p>
</div>

<div class="card">
<h2><?php echo $totalItems; ?></h2>
<p>Total Listings</p>
</div>

<div class="card">
<h2><?php echo $totalBookings; ?></h2>
<p>Total Bookings</p>
</div>

</div>

<h2>Latest Users</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
</tr>

<?php

$users = mysqli_query(
$conn,
"SELECT * FROM users ORDER BY id DESC LIMIT 10"
);

while($row=mysqli_fetch_assoc($users))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['fullname']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['role']; ?></td>

</tr>

<?php
}
?>

</table>

<h2>Latest Listings</h2>

<table>

<tr>

<th>ID</th>
<th>Title</th>
<th>Price</th>

</tr>

<?php

$items = mysqli_query(
$conn,
"SELECT * FROM items ORDER BY id DESC LIMIT 10"
);

while($item=mysqli_fetch_assoc($items))
{
?>

<tr>

<td><?php echo $item['id']; ?></td>

<td><?php echo $item['title']; ?></td>

<td>Rs <?php echo $item['price_per_day']; ?></td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>