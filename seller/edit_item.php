<?php
session_start();
include("../db.php");

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("SELECT * FROM items WHERE id = ? AND seller_id = ? LIMIT 1");
$stmt->bind_param('ii', $id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
$stmt->close();

$message = '';
if (!$item) {
    $message = 'Item not found.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update']) && $item) {
    $title       = trim($_POST['title']       ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = floatval($_POST['price']   ?? 0);
    $category    = trim($_POST['category']    ?? $item['category']);
    $location    = trim($_POST['location']    ?? $item['location']);
    $featured    = isset($_POST['featured']) ? 1 : 0;
    $commission  = $featured ? 10.00 : 0.00;

    $upd = $conn->prepare("UPDATE items SET title=?, description=?, price_per_day=?, category=?, location=?, featured=?, commission_rate=? WHERE id=? AND seller_id=?");
    $upd->bind_param('ssdssidii', $title, $description, $price, $category, $location, $featured, $commission, $id, $_SESSION['user_id']);
    if ($upd->execute()) {
        $upd->close();
        header('Location: my_items.php');
        exit;
    } else {
        $message = 'Failed to update item.';
        $upd->close();
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Item</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; background: #f5f7fb; margin: 0; }
        .sidebar { width: 250px; height: 100vh; background: #1A3A4A; position: fixed; padding-top: 20px; }
        .sidebar h2 { color: white; text-align: center; }
        .sidebar a { display: block; color: white; padding: 15px; text-decoration: none; }
        .sidebar a:hover { background: #2E5567; }
        .content { margin-left: 260px; padding: 28px; }
        .card { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 6px 18px rgba(17,24,39,0.06); max-width: 700px; }
        h1 { margin-top: 0; }
        .form-row { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; color: #23334a; }
        input[type=text], input[type=number], textarea, select {
            width: 100%; padding: 10px; border: 1px solid #d6e0ea; border-radius: 6px; background: #fbfdff; box-sizing: border-box;
        }
        textarea { min-height: 120px; resize: vertical; }
        .btn { background: #2b7cff; color: #fff; padding: 10px 14px; border-radius: 6px; border: none; cursor: pointer; }
        .muted { color: #6b7a89; font-size: 0.95rem; }
        .img-preview { max-width: 180px; border-radius: 6px; border: 1px solid #e1e8ef; }
        .note { font-size: 0.9rem; color: #7a8b99; }
        .message { padding: 10px; margin-bottom: 12px; border-radius: 6px; }
        .message.success { background: #e6ffed; color: #0b6f2c; border: 1px solid #cfe9d0; }
        .message.error   { background: #fff0f0; color: #8b1f1f; border: 1px solid #f2c6c6; }

        /* Featured box */
        .featured-box {
            border: 2px solid #4ECDC4; border-radius: 8px; padding: 14px 16px;
            background: #f0fffe; margin-bottom: 16px;
        }
        .featured-box label { font-weight: bold; color: #1A3A4A; cursor: pointer; display: flex; align-items: center; gap: 10px; }
        .featured-box input[type="checkbox"] { width: 18px; height: 18px; cursor: pointer; }
        .featured-box .fnote { font-size: 13px; color: #555; margin-top: 6px; padding-left: 28px; }
        .featured-badge { background: #4ECDC4; color: #fff; font-size: 11px; padding: 2px 8px; border-radius: 10px; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2 style="color:white;text-align:center;">Seller Panel</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="add_item.php">Add Item</a>
    <a href="my_items.php">My Items</a>
    <a href="manage_bookings.php">Manage Bookings</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="content">
    <div class="card">
        <h1>Edit Item</h1>

        <?php if ($message): ?>
            <div class="message <?php echo ($message === 'Item updated successfully.' ? 'success' : 'error'); ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($item): ?>
        <form method="POST">

            <div class="form-row">
                <label>Title</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($item['title']); ?>" required>
            </div>

            <div class="form-row">
                <label>Description</label>
                <textarea name="description"><?php echo htmlspecialchars($item['description']); ?></textarea>
            </div>

            <div class="form-row">
                <label>Price per day (Rs)</label>
                <input type="number" name="price" step="0.01" value="<?php echo htmlspecialchars($item['price_per_day']); ?>">
            </div>

            <div class="form-row">
                <label>Category</label>
                <select name="category">
                    <?php
                    $cats = ['Electronics','Vehicles','Furniture','Tools','Events','Sports'];
                    foreach($cats as $c){
                        $sel = ($item['category'] === $c) ? 'selected' : '';
                        echo "<option $sel>" . htmlspecialchars($c) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-row">
                <label>Location</label>
                <input type="text" name="location" value="<?php echo htmlspecialchars($item['location']); ?>">
            </div>

            <div class="form-row">
                <label>Current image</label>
                <?php if (!empty($item['image']) && file_exists(__DIR__ . '/../uploads/products/' . $item['image'])): ?>
                    <img src="../uploads/products/<?php echo rawurlencode($item['image']); ?>" class="img-preview" alt="">
                <?php else: ?>
                    <div class="note">No image available for this item.</div>
                <?php endif; ?>
            </div>

            <!-- FEATURED TOGGLE -->
            <div class="featured-box">
                <label>
                    <input type="checkbox" name="featured" value="1" <?php echo $item['featured'] ? 'checked' : ''; ?>>
                    <span>⭐ Feature this item on the homepage <span class="featured-badge">10% commission</span></span>
                </label>
                <div class="fnote">
                    Featured items appear on the <strong>homepage</strong> and get more visibility.<br>
                    A <strong>10% commission</strong> is charged per successful rental for featured items.<br>
                    Current status:
                    <?php if($item['featured']): ?>
                        <strong style="color:#4ECDC4;">⭐ Currently Featured</strong> (<?php echo $item['commission_rate']; ?>% commission)
                    <?php else: ?>
                        <strong style="color:#888;">Not Featured</strong> (0% commission)
                    <?php endif; ?>
                </div>
            </div>

            <div style="margin-top:10px;">
                <button class="btn" type="submit" name="update">Save Changes</button>
                <a href="my_items.php" style="margin-left:12px;" class="muted">Cancel</a>
            </div>

        </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>