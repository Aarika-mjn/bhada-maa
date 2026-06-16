<?php
session_start();
include("../db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$message     = '';
$messageType = 'error';

if (isset($_POST['add'])) {

    $title       = trim($_POST['title']       ?? '');
    $description = trim($_POST['description'] ?? '');
    $category    = trim($_POST['category']    ?? '');
    $price       = floatval($_POST['price']   ?? 0);
    $location    = trim($_POST['location']    ?? '');
    $featured    = isset($_POST['featured']) ? 1 : 0;
    // Commission: 10% if featured, 0% if not
    $commission  = $featured ? 10.00 : 0.00;

    $image = '';

    if (!empty($_FILES['image']['name'])) {
        $fileError = $_FILES['image']['error'];
        if ($fileError !== UPLOAD_ERR_OK) {
            $uploadErrors = [
                UPLOAD_ERR_INI_SIZE   => 'File exceeds server upload limit.',
                UPLOAD_ERR_FORM_SIZE  => 'File exceeds form upload limit.',
                UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
                UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
                UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder on server.',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
                UPLOAD_ERR_EXTENSION  => 'Upload blocked by a PHP extension.',
            ];
            $message = $uploadErrors[$fileError] ?? 'Unknown upload error (code ' . $fileError . ').';
        } else {
            $tmpPath  = $_FILES['image']['tmp_name'];
            $origName = $_FILES['image']['name'];
            $fileSize = $_FILES['image']['size'];
            $maxBytes = 5 * 1024 * 1024;

            if ($fileSize > $maxBytes) {
                $message = 'Image is too large. Maximum allowed size is 5 MB.';
            } else {
                $imgInfo = @getimagesize($tmpPath);
                $allowedTypes = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF];
                if (!$imgInfo || !in_array($imgInfo[2], $allowedTypes)) {
                    $message = 'Invalid file type. Please upload a JPG, PNG, or GIF image.';
                } else {
                    $safeName = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($origName));
                    $image    = $safeName;
                    $uploadDir = '/Applications/XAMPP/xamppfiles/htdocs/bhadaa-maa/uploads/products/';
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                    if (!move_uploaded_file($tmpPath, $uploadDir . $image)) {
                        $message = 'Could not save the image. Check folder permissions.';
                        $image = '';
                    }
                }
            }
        }
    }

    if ($message === '') {
        $seller_id = (int) $_SESSION['user_id'];
        $stmt = $conn->prepare(
            "INSERT INTO items (seller_id, title, description, category, price_per_day, location, image, featured, commission_rate)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            $message = 'Database error: ' . htmlspecialchars($conn->error);
        } else {
            $stmt->bind_param('isssdssid', $seller_id, $title, $description, $category, $price, $location, $image, $featured, $commission);
            if ($stmt->execute()) {
                $messageType = 'success';
                $message     = 'Item added successfully!' . ($featured ? ' (Featured — 10% commission applies)' : '');
            } else {
                $message = 'Failed to add item: ' . htmlspecialchars($stmt->error);
            }
            $stmt->close();
        }
    } else {
        $messageType = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Item</title>
<style>
  body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; }
  .sidebar { width: 250px; height: 100vh; background: #1A3A4A; position: fixed; top: 0; left: 0; padding-top: 20px; overflow-y: auto; }
  .sidebar h2 { color: white; text-align: center; margin-bottom: 10px; }
  .sidebar a  { display: block; color: white; padding: 15px; text-decoration: none; }
  .sidebar a:hover { background: #2E5567; }
  .content { margin-left: 260px; padding: 30px; max-width: 650px; }
  .form-row { margin-bottom: 14px; }
  .form-row label { display: block; margin-bottom: 4px; font-weight: bold; font-size: 14px; }
  .form-row input, .form-row textarea, .form-row select {
    width: 100%; padding: 9px 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; box-sizing: border-box;
  }
  .form-row textarea { min-height: 90px; resize: vertical; }
  .btn { background: #4ECDC4; color: #fff; padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer; font-size: 15px; }
  .btn:hover { background: #38b2aa; }
  .msg { padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
  .msg.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
  .msg.error   { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
  #preview { display: none; max-width: 200px; margin-top: 8px; border-radius: 6px; border: 1px solid #ccc; }

  /* Featured checkbox box */
  .featured-box {
    border: 2px solid #4ECDC4; border-radius: 8px; padding: 14px 16px;
    background: #f0fffe; margin-bottom: 14px;
  }
  .featured-box label { font-weight: bold; color: #1A3A4A; cursor: pointer; display: flex; align-items: center; gap: 10px; }
  .featured-box input[type="checkbox"] { width: 18px; height: 18px; cursor: pointer; }
  .featured-box .note { font-size: 13px; color: #555; margin-top: 6px; padding-left: 28px; }
  .featured-badge { background: #4ECDC4; color: #fff; font-size: 11px; padding: 2px 8px; border-radius: 10px; }
</style>
</head>
<body>

<div class="sidebar">
  <h2>Seller Panel</h2>
  <a href="dashboard.php">Dashboard</a>
  <a href="add_item.php">Add Item</a>
  <a href="my_items.php">My Items</a>
  <a href="manage_bookings.php">Manage Bookings</a>
  <a href="../logout.php">Logout</a>
</div>

<div class="content">
  <h1>Add Item</h1>

  <?php if ($message): ?>
    <div class="msg <?php echo htmlspecialchars($messageType); ?>">
      <?php echo $message; ?>
    </div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">

    <div class="form-row">
      <label for="title">Item Title *</label>
      <input type="text" id="title" name="title" placeholder="e.g. Canon EOS R50 Camera" required
             value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>" required>
    </div>

    <div class="form-row">
      <label for="description">Description</label>
      <textarea id="description" name="description" placeholder="Describe the item, condition, what's included…" required><?php
        echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '';
      ?></textarea>
    </div>

    <div class="form-row">
      <label for="category">Category</label>
      <select id="category" name="category">
        <?php
        $cats = ['Electronics','Vehicles','Furniture','Tools','Events','Sports'];
        $sel  = $_POST['category'] ?? '';
        foreach ($cats as $c) {
            $selected = ($sel === $c) ? 'selected' : '';
            echo "<option $selected>" . htmlspecialchars($c) . "</option>";
        }
        ?>
      </select>
    </div>

    <div class="form-row">
      <label for="price">Price Per Day (NPR)</label>
      <input type="number" id="price" name="price" min="0" step="0.01" placeholder="e.g. 500" required
             value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>">
    </div>

    <div class="form-row">
      <label for="location">Location</label>
      <input type="text" id="location" name="location" placeholder="e.g. Kathmandu" required
             value="<?php echo isset($_POST['location']) ? htmlspecialchars($_POST['location']) : ''; ?>">
    </div>

    <div class="form-row">
      <label for="image">Item Photo (JPG / PNG / GIF, max 5 MB)</label>
      <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif"
             onchange="previewImage(this)" required>
      <img id="preview" src="" alt="Preview">
    </div>

    <!-- FEATURED OPTION -->
    <div class="featured-box">
      <label>
        <input type="checkbox" name="featured" value="1" <?php echo isset($_POST['featured']) ? 'checked' : ''; ?>>
        <span>⭐ Feature this item on the homepage <span class="featured-badge">10% commission</span></span>
      </label>
      <div class="note">
        Featured items appear on the <strong>BHADA-MAA homepage</strong> and get more visibility.<br>
        A <strong>10% commission</strong> is charged on each successful rental for featured items.<br>
        Non-featured items are listed on the browse page only, with <strong>0% commission</strong>.
      </div>
    </div>

    <div class="form-row">
      <button class="btn" type="submit" name="add">Add Item</button>
    </div>

  </form>
</div>

<script>
function previewImage(input) {
  const preview = document.getElementById('preview');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
    reader.readAsDataURL(input.files[0]);
  } else {
    preview.style.display = 'none';
    preview.src = '';
  }
}
</script>
</body>
</html>