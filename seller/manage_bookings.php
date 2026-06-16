<?php
session_start();
include("../db.php");

if(!isset($_SESSION['user_id'])){
	header("Location: ../login.php");
	exit();
}

$seller_id = $_SESSION['user_id'];

$query = mysqli_query($conn, "SELECT bookings.*, items.title, users.fullname AS buyer_name, users.phone AS buyer_phone
	FROM bookings
	JOIN items ON bookings.item_id = items.id
	LEFT JOIN users ON bookings.buyer_id = users.id
	WHERE items.seller_id='$seller_id' ORDER BY bookings.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Bookings</title>
<style>
body{font-family:Arial;background:#f5f5f5;margin:0}
.sidebar{width:250px;height:100vh;background:#1A3A4A;position:fixed;padding-top:20px}
.sidebar a{display:block;color:white;padding:15px;text-decoration:none}
.sidebar a:hover{background:#2E5567}
.content{margin-left:260px;padding:20px}
table{width:100%;background:#fff;border-collapse:collapse}
th,td{padding:12px;border:1px solid #ddd;text-align:left}
.actions a{margin-right:8px;text-decoration:none;color:#1A3A4A}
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

<div class="content">
	<h1>Manage Bookings</h1>

	<table>
	<tr>
		<th>Item</th>
		<th>Buyer</th>
		<th>Phone</th>
		<th>Start</th>
		<th>End</th>
		<th>Price</th>
		<th>Status</th>
		<th>Action</th>
	</tr>

	<?php while($row = mysqli_fetch_assoc($query)) { ?>
	<tr>
		<td><?php echo htmlspecialchars($row['title']); ?></td>
		<td><?php echo htmlspecialchars($row['buyer_name'] ?? $row['buyer_id']); ?></td>
		<td><?php echo htmlspecialchars($row['buyer_phone'] ?? ''); ?></td>
		<td><?php echo htmlspecialchars($row['start_date']); ?></td>
		<td><?php echo htmlspecialchars($row['end_date']); ?></td>
		<td>Rs <?php echo htmlspecialchars($row['total_price']); ?></td>
		<td><?php echo htmlspecialchars($row['status']); ?></td>
		<td class="actions">
			<a href="approve_booking.php?id=<?php echo $row['id']; ?>">Approve</a> |
			<a href="reject_booking.php?id=<?php echo $row['id']; ?>">Reject</a>
		</td>
	</tr>
	<?php } ?>

	</table>

</div>

</body>
</html>