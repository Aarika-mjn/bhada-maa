<?php
session_start();
include("db.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare(
    "SELECT items.*, users.fullname FROM items JOIN users ON items.seller_id = users.id WHERE items.id = ? LIMIT 1"
);
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$item = $res->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($item['title'] ?? 'Item'); ?></title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <style>
        .detail-wrap{max-width:1000px;margin:48px auto;padding:20px}
        .detail-card{display:flex;gap:24px;background:#fff;padding:20px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.06)}
        .detail-left{flex:0 0 420px}
        .detail-left img{width:100%;height:auto;border-radius:8px;border:1px solid #eef3f8}
        .detail-right{flex:1}
        h1{margin:0 0 8px}
        .meta{color:#6b7a89;margin:6px 0}
        .price{font-size:1.4rem;font-weight:700;margin:10px 0}
        .desc{margin-top:12px;line-height:1.5;color:#334155}
        .btn-primary{display:inline-block;background:#2b7cff;color:#fff;padding:10px 14px;border-radius:6px;text-decoration:none}
        .small{font-size:0.95rem;color:#556}
    </style>
</head>
<body>

<nav>
    <div style="display:flex;align-items:center;gap:16px;">
        <a href="index.php" class="logo">
            <img src="uploads/Logo.png" width="140px" alt="Logo">
        </a>
    </div>

    <div class="nav-center">
        <div style="position:relative;">
            <input type="search" id="search" placeholder="Search items, e.g. camera">
            <div id="search-results" class="search-results"></div>
        </div>
    </div>

    <div style="display:flex;align-items:center;">
        <div class="dropdown">
            <button class="dropbtn">Categories ▾</button>
            <div class="dropdown-content">
                <a href="browse_items.php?category=Electronics">Electronics</a>
                <a href="browse_items.php?category=Vehicles">Vehicles</a>
                <a href="browse_items.php?category=Furniture">Furniture</a>
                <a href="browse_items.php?category=Tools">Tools</a>
                <a href="browse_items.php?category=Events">Events</a>
                <a href="browse_items.php?category=Sports">Sports</a>
            </div>
        </div>

        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'buyer'): ?>
                <a href="buyer/dashboard.php" class="btn">Dashboard</a>
            <?php elseif(isset($_SESSION['role']) && $_SESSION['role'] === 'seller'): ?>
                <a href="seller/dashboard.php" class="btn">Dashboard</a>
            <?php endif; ?>
            <a href="logout.php" class="btn">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn">Login</a>
            <a href="signup.php" class="btn">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>

<div class="detail-wrap">
    <div class="detail-card">
        <div class="detail-left">
            <?php if (!empty($item['image']) && file_exists(__DIR__ . '/uploads/products/' . $item['image'])): ?>
                <img src="uploads/products/<?php echo rawurlencode($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
            <?php else: ?>
                <img src="uploads/Logo.png" alt="placeholder">
            <?php endif; ?>
        </div>

        <div class="detail-right">
            <h1><?php echo htmlspecialchars($item['title']); ?></h1>
            <div class="meta">Owner: <?php echo htmlspecialchars($item['fullname']); ?></div>
            <div class="meta">Category: <?php echo htmlspecialchars($item['category']); ?></div>
            <div class="meta">Location: <?php echo htmlspecialchars($item['location']); ?></div>
            <div class="price">Rs <?php echo htmlspecialchars($item['price_per_day']); ?> / day</div>

            <div class="desc"><strong>Description</strong>
                <p><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
            </div>

            <div style="margin-top:14px">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a class="btn-primary" href="book_item.php?id=<?php echo $item['id']; ?>">Checkout</a>
                <?php else: ?>
                    <a class="btn-primary" href="login.php">Login to Rent</a>
                <?php endif; ?>
            </div>
            <div style="margin-top:10px" class="small">Want to see more? Contact the owner after booking.</div>
        </div>
    </div>
</div>

</body>
</html>

<script src="script.js"></script>