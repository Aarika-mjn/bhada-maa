<?php
session_start();
include("../db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$totalBookings = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM bookings WHERE buyer_id='$user_id'")
);

$activeBookings = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM bookings
    WHERE buyer_id='$user_id'
    AND status='Approved'")
);

$completedBookings = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM bookings
    WHERE buyer_id='$user_id'
    AND status='Returned'")
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Buyer Dashboard</title>

<style>

body{
font-family:Arial;
background:#f5f5f5;
margin:0;
padding-top:64px;
}
nav{
    background:#f8f5f5;
    color:#333;
    padding:12px 30px;
    position:fixed;
    top:0;
    left:0;
    right:0;
    width:100%;
    z-index:1100;

    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.logo{
    font-size:24px;
    font-weight:bold;
}

.btn{
    background:#1A3A4A;
    color:white;
    text-decoration:none;
    padding:8px 14px;
    border-radius:5px;
    margin-left:10px;
}

/* SEARCH */
.nav-center{
    flex:1;
    display:flex;
    justify-content:center;
}

.welcome{font-size:18px;color:#24333b;font-weight:600}

#search{
    width:420px;
    max-width:60vw;
    padding:10px 12px;
    border:1px solid #ddd;
    border-radius:6px;
    outline:none;
}

.search-results{
    position:absolute;
    background:white;
    width:420px;
    max-width:60vw;
    margin-top:6px;
    border:1px solid #eee;
    border-radius:6px;
    box-shadow:0 6px 20px rgba(0,0,0,0.08);
    z-index:1000;
    display:none;
}

.search-results a{
    display:block;
    padding:10px 12px;
    color:#333;
    text-decoration:none;
    border-bottom:1px solid #f5f5f5;
}

.search-results a:hover{
    background:#f7f7f7;
}




.sidebar{
width:250px;
height:calc(100vh - 64px);
background:#1A3A4A;
position:fixed;
top:64px;
padding-top:20px;
z-index:900;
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
padding-top:90px; /* leave space for fixed navbar */
}

.cards{
display:flex;
gap:20px;
}

.card{
background:white;
padding:20px;
width:250px;
border-radius:10px;
box-shadow:0 0 10px #ddd;
}

.card h2{
margin:0;
}

table{
width:100%;
background:white;
margin-top:20px;
border-collapse:collapse;
}

table th,
table td{
padding:12px;
border:1px solid #ddd;
}

</style>

</head>

<body>

<div class="sidebar">

<h2 style="color:white;text-align:center;">
Buyer Panel
</h2>

<a href="dashboard.php">Dashboard</a>
<a href="my_bookings.php">My Bookings</a>
<a href="../browse_items.php">Browse Items</a>
    <!-- profile removed -->
<a href="../logout.php">Logout</a>

</div>

<nav>
    <div style="display:flex;align-items:center;gap:16px;">
        <a href="../index.php" class="logo"> 
            <img src="../uploads/Logo.png" width="150px" alt="Logo">
        </a>
    </div>

    <div class="nav-center">
        <div class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? ''); ?></div>
    </div>

</nav>

<div class="content">


<div class="cards">

<div class="card">
<h2><?php echo $totalBookings; ?></h2>
<p>Total Bookings</p>
</div>

<div class="card">
<h2><?php echo $activeBookings; ?></h2>
<p>Active Rentals</p>
</div>

<div class="card">
<h2><?php echo $completedBookings; ?></h2>
<p>Completed Rentals</p>
</div>

</div>

<h2>Latest Available Rentals</h2>

<table>

<tr>
<th>Image</th>
<th>Item</th>
<th>Price/Day</th>
<th>Location</th>
<th>Action</th>
</tr>

<?php

$query = mysqli_query($conn,"
SELECT * FROM items
ORDER BY id DESC
LIMIT 10
");

while($row=mysqli_fetch_assoc($query))
{
?>

<tr>

<td>
<img src="../uploads/products/<?php echo $row['image']; ?>"
width="80">
</td>

<td><?php echo $row['title']; ?></td>

<td>
Rs <?php echo $row['price_per_day']; ?>
</td>

<td>
<?php echo $row['location']; ?>
</td>

<td>
<a href="../item_details.php?id=<?php echo $row['id']; ?>">
View
</a>
</td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>