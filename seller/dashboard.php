<?php
session_start();
include("../db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

$totalItems = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM items WHERE seller_id='$seller_id'")
);

$totalBookings = mysqli_num_rows(
    mysqli_query($conn,
        "SELECT bookings.*
         FROM bookings
         JOIN items ON bookings.item_id = items.id
         WHERE items.seller_id='$seller_id'"
    )
);

$totalEarningsRow = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT SUM(total_price) as earnings
         FROM bookings
         JOIN items ON bookings.item_id = items.id
         WHERE items.seller_id='$seller_id'
         AND bookings.status='Paid'"
    )
);

$totalEarnings = $totalEarningsRow['earnings'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Seller Dashboard</title>

<style>
body{font-family:Arial;background:#f5f5f5;margin:0;padding-top:64px}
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


.actions{margin-top:12px}
.actions a{display:inline-block;margin-right:10px;padding:8px 12px;background:#4ECDC4;color:#fff;text-decoration:none;border-radius:6px}
</style>

</head>
<body>
  
<div class="sidebar">
    <h2 style="color:white;text-align:center;">Seller Panel</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="add_item.php">Add Item</a>
    <a href="my_items.php">My Items</a>
    <a href="manage_bookings.php">Manage Bookings</a>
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
            <h2><?php echo $totalItems; ?></h2>
            <p>Total Listings</p>
        </div>

        <div class="card">
            <h2><?php echo $totalBookings; ?></h2>
            <p>Total Bookings</p>
        </div>

        <div class="card">
            <h2>Rs <?php echo number_format($totalEarnings,2); ?></h2>
            <p>Total Earnings</p>
        </div>
    </div>

    <div class="actions">
        <a href="add_item.php">Add New Item</a>
        <a href="my_items.php">My Items</a>
        <a href="manage_bookings.php">Manage Bookings</a>
    </div>

</div>

</body>
</html>