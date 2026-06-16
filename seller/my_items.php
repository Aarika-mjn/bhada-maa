<?php
session_start();
include("../db.php");

if(!isset($_SESSION['user_id'])){
	header("Location: ../login.php");
	exit();
}

$seller_id = $_SESSION['user_id'];

$query = mysqli_query($conn, "SELECT * FROM items WHERE seller_id='$seller_id'");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Items</title>
<style>
body{font-family:Arial;background:#f5f5f5;margin:0}
.sidebar{width:250px;height:100vh;background:#1A3A4A;position:fixed;padding-top:20px}
.sidebar a{display:block;color:white;padding:15px;text-decoration:none}
.sidebar a:hover{background:#2E5567}
.content{margin-left:260px;padding:20px}
table{width:100%;background:#fff;border-collapse:collapse}
th,td{padding:12px;border:1px solid #ddd;text-align:left}
img.thumb{width:100px;border-radius:6px}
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
	<h1>My Items</h1>

	<table>
	<tr>
		<th>Image</th>
		<th>Title</th>
		<th>Price</th>
		<th>Action</th>
	</tr>

	<?php while($row = mysqli_fetch_assoc($query)) { ?>
	<tr>
		<td><img class="thumb" src="../uploads/products/<?php echo htmlspecialchars($row['image']); ?>" alt=""></td>
		<td><?php echo htmlspecialchars($row['title']); ?></td>
		<td>Rs <?php echo htmlspecialchars($row['price_per_day']); ?></td>
		<td class="actions">
			<a href="edit_item.php?id=<?php echo $row['id']; ?>">Edit</a> |
			<a href="delete_item.php?id=<?php echo $row['id']; ?>">Delete</a>
		</td>
	</tr>
	<?php } ?>

	</table>

</div>

</body>
</html>