<?php
session_start();
include('db.php');

$search   = '';
$category = '';

if (isset($_GET['category']) && $_GET['category'] !== '') {
    $category = trim($_GET['category']);
    $stmt = $conn->prepare('SELECT * FROM items WHERE category = ? ORDER BY featured DESC, id DESC');
    $stmt->bind_param('s', $category);
    $stmt->execute();
    $res = $stmt->get_result();
} elseif (isset($_GET['search']) && $_GET['search'] !== '') {
    $search = trim($_GET['search']);
    $like = "%" . $search . "%";
    $stmt = $conn->prepare('SELECT * FROM items WHERE title LIKE ? OR category LIKE ? OR location LIKE ? ORDER BY featured DESC, id DESC');
    $stmt->bind_param('sss', $like, $like, $like);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query('SELECT * FROM items ORDER BY featured DESC, id DESC');
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Browse Rentals — BHADA-MAA</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <style>
        .featured-tag {
            background: #4ECDC4; color: #fff;
            font-size: 11px; padding: 2px 8px;
            border-radius: 10px; display: inline-block;
            margin-bottom: 4px;
        }
        .browse-card { position: relative; }
        .browse-grid{
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;

    padding: 30px;
    margin: 20px auto;

    max-width: 1300px;
}

.browse-card{
    background: #fff;
    border-radius: 12px;

    padding: 15px;
    margin: 5px;

    box-shadow: 0 2px 10px rgba(0,0,0,0.1);

    transition: 0.3s;
    position: relative;
}

.browse-card:hover{
    transform: translateY(-5px);
}

.browse-card img{
    width: 100%;
    height: 220px;
    object-fit: cover;

    border-radius: 10px;

    margin-bottom: 12px;
}

.browse-card h3{
    margin: 10px 0;
}

.meta{
    margin: 6px 0;
    color: #666;
}

.rent{
    display: inline-block;

    margin-top: 12px;
    padding: 10px 16px;

    background: #1A3A4A;
    color: white;

    text-decoration: none;
    border-radius: 6px;
}

.rent:hover{
    background: #244b5e;
}

.featured-tag{
    position: absolute;
    top: 25px;
    right: 25px;

    background: gold;
    color: black;

    padding: 5px 10px;
    border-radius: 20px;

    font-size: 12px;
    font-weight: bold;
}
    </style>
</head>
<body>

<nav>
    <div style="display:flex;align-items:center;gap:16px;">
        <a href="index.php" class="logo"><img src="uploads/Logo.png" width="150px" alt="Logo"></a>
    </div>
    <div class="nav-center">
        <div style="position:relative;">
            <input type="search" id="search" placeholder="Search items, e.g. camera" value="<?php echo htmlspecialchars($search); ?>">
            <div id="search-results" class="search-results"></div>
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:10px;">
        <div class="dropdown">
            <button class="dropbtn">Categories ▾</button>
            <div class="dropdown-content">
                <a href="browse_items.php">All</a>
                <a href="browse_items.php?category=Electronics">Electronics</a>
                <a href="browse_items.php?category=Vehicles">Vehicles</a>
                <a href="browse_items.php?category=Furniture">Furniture</a>
                <a href="browse_items.php?category=Tools">Tools</a>
                <a href="browse_items.php?category=Events">Events</a>
                <a href="browse_items.php?category=Sports">Sports</a>
            </div>
        </div>
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'buyer'): ?>
                <a href="buyer/dashboard.php" class="btn">Dashboard</a>
            <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'seller'): ?>
                <a href="seller/dashboard.php" class="btn">Dashboard</a>
            <?php endif; ?>
            <a href="logout.php" class="btn">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn">Login</a>
            <a href="signup.php" class="btn">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>



    <div class="browse-grid">
        <?php if ($res && $res->num_rows > 0): ?>
            <?php while ($row = $res->fetch_assoc()): ?>
                <div class="browse-card">
                    <?php
                    $imgFile = !empty($row['image']) ? $row['image'] : '';
                    if ($imgFile && file_exists(__DIR__ . '/uploads/products/' . $imgFile)) {
                        $imgPath = 'uploads/products/' . rawurlencode($imgFile);
                    } else {
                        $imgPath = 'uploads/Logo.png';
                    }
                    ?>
                    <img src="<?php echo $imgPath; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                    <?php if($row['featured']): ?>
                        <span class="featured-tag">Featured</span>
                    <?php endif; ?>
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <div class="meta">Category: <?php echo htmlspecialchars($row['category']); ?></div>
                    <div class="meta">Location: <?php echo htmlspecialchars($row['location']); ?></div>
                    <div class="meta">Rs <?php echo htmlspecialchars($row['price_per_day']); ?> / day</div>
                    <a class="rent" href="item_details.php?id=<?php echo (int)$row['id']; ?>">View Details</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="padding:20px;">No items found.</p>
        <?php endif; ?>
    </div>
</div>

<script src="script.js"></script>
</body>
</html>