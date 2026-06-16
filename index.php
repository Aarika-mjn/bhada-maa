<?php
session_start();
include('db.php');
?>

<!DOCTYPE html>
<html>
<head>
    <title>BHADA-MAA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <div style="display:flex;align-items:center;gap:16px;">
        <a href="index.php" class="logo">
            <img src="uploads/Logo.png" width="150px" alt="Logo">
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
                <a href="browse_items.php">All</a>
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

<section class="hero" style="background-image:url('uploads/Untitled design (1).png'); min-height:600px;">
    <div class="hero-content">
        <h1>Rent Anything, Anytime</h1>
        <p>Cameras, Bikes, Tools, Furniture and more.</p>
        <a href="signup.php" class="hero-btn">Get Started</a>
    </div>
</section>

<!-- FEATURED PRODUCTS ONLY -->
<section id="latest" class="products-section">
    <h2 style="text-align:center;margin-top:20px;">Featured Rentals</h2>
    <p style="text-align:center;color:#888;font-size:14px;margin-bottom:16px;">
        Hand-picked items from top sellers
    </p>

    <div class="products-scroll" id="products-scroll">
        <?php
        // Only show featured items on homepage
        $query = mysqli_query($conn, "SELECT * FROM items WHERE featured = 1 ORDER BY id DESC LIMIT 20");
        $count = mysqli_num_rows($query);
        if($count === 0):
        ?>
            <p style="text-align:center;padding:30px;color:#888;width:100%;">
                No featured items yet. <a href="browse_items.php">Browse all items →</a>
            </p>
        <?php else: ?>
        <?php while($row = mysqli_fetch_assoc($query)):
            $cat   = $row['category'] ?? 'Other';
            $image = !empty($row['image']) ? $row['image'] : 'placeholder.png';
        ?>
        <div class="product-card" data-category="<?php echo htmlspecialchars($cat); ?>">
            <img src="uploads/products/<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
            <p class="meta">Rs <?php echo htmlspecialchars($row['price_per_day']); ?> / day</p>
            <a class="rent-btn" href="item_details.php?id=<?php echo $row['id']; ?>">Rent It</a>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>

    <div style="text-align:center;margin-top:20px;margin-bottom:10px;">
        <a href="browse_items.php" style="background:#1A3A4A;color:#fff;padding:10px 24px;border-radius:6px;text-decoration:none;font-size:15px;">
            Browse All Items →
        </a>
    </div>
</section>

<!-- HOW IT WORKS -->
<section id="how" style="background:#1A3A4A; padding:60px 20px; margin-top:30px;">
    <h2 style="text-align:center; color:white; font-size:32px; margin-bottom:8px;">How does renting work?</h2>
    <p style="text-align:center; color:#aaa; margin-bottom:40px; font-size:15px;">Simple for both renters and owners</p>
    <div style="display:flex; justify-content:center; gap:40px; flex-wrap:wrap; max-width:1100px; margin:0 auto;">
        <div style="text-align:center; max-width:220px;">
            <div style="width:60px;height:60px;border-radius:50%;background:#4ECDC4;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:22px;font-weight:bold;color:#1A3A4A;">1</div>
            <h3 style="color:white;margin-bottom:8px;">Search and Browse</h3>
            <p style="color:#aaa;font-size:14px;line-height:1.6;">Search for items by category, or keyword.</p>
        </div>
        <div style="text-align:center; max-width:220px;">
            <div style="width:60px;height:60px;border-radius:50%;background:#4ECDC4;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:22px;font-weight:bold;color:#1A3A4A;">2</div>
            <h3 style="color:white;margin-bottom:8px;">Book & Pay</h3>
            <p style="color:#aaa;font-size:14px;line-height:1.6;">Select your dates, confirm the booking, and pay securely.</p>
        </div>
        <div style="text-align:center; max-width:220px;">
            <div style="width:60px;height:60px;border-radius:50%;background:#4ECDC4;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:22px;font-weight:bold;color:#1A3A4A;">3</div>
            <h3 style="color:white;margin-bottom:8px;">Pick Up or Delivery</h3>
            <p style="color:#aaa;font-size:14px;line-height:1.6;">Go pick it up from the owner or choose home delivery.</p>
        </div>
        <div style="text-align:center; max-width:220px;">
            <div style="width:60px;height:60px;border-radius:50%;background:#4ECDC4;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:22px;font-weight:bold;color:#1A3A4A;">4</div>
            <h3 style="color:white;margin-bottom:8px;">Return</h3>
            <p style="color:#aaa;font-size:14px;line-height:1.6;">Return it on time to the owners.</p>
        </div>
    </div>
</section>

<!-- TRUST BADGES -->
<section style="background:#f9f9f9; padding:60px 20px;">
    <div style="display:flex; justify-content:center; gap:40px; flex-wrap:wrap; max-width:1100px; margin:0 auto;">
        <div style="text-align:center; max-width:220px;">
            <div style="font-size:40px;margin-bottom:12px;">🔒</div>
            <h3 style="color:#1A3A4A;margin-bottom:8px;">Verified Users</h3>
            <p style="color:#777;font-size:14px;line-height:1.6;">All users verified by phone number before renting or listing.</p>
        </div>
        <div style="text-align:center; max-width:220px;">
            <div style="font-size:40px;margin-bottom:12px;">💳</div>
            <h3 style="color:#1A3A4A;margin-bottom:8px;">Secure Payment</h3>
            <p style="color:#777;font-size:14px;line-height:1.6;">Pay securely; money is only released after booking is confirmed.</p>
        </div>
        <div style="text-align:center; max-width:220px;">
            <div style="font-size:40px;margin-bottom:12px;">🛡️</div>
            <h3 style="color:#1A3A4A;margin-bottom:8px;">Damage Protection</h3>
            <p style="color:#777;font-size:14px;line-height:1.6;">Security deposits protect owners. Disputes resolved by our team.</p>
        </div>
    </div>
</section>

<!-- CONTACT & FOOTER -->
<section id="contact" style="background:#0f2530; padding:60px 40px; color:white;">
    <div style="display:flex; gap:60px; max-width:1100px; margin:0 auto; flex-wrap:wrap; justify-content:space-between;">
        <div style="max-width:320px;">
            <h2 style="color:#4ECDC4;font-size:26px;margin-bottom:12px;">BHADA-MAA</h2>
            <p style="color:#aaa;font-size:13px;margin-bottom:4px;">Nepal's peer-to-peer rental marketplace.</p>
            <p style="color:#aaa;font-size:13px;">Rent cheap, earn more from one item.</p>
            <div style="margin-top:20px;">
                <p style="color:#aaa;margin:6px 0;font-size:14px;"><a href="#" style="color:#4ECDC4;text-decoration:none;">Facebook: bhada-maa</a></p>
                <p style="color:#aaa;margin:6px 0;font-size:14px;"><a href="#" style="color:#4ECDC4;text-decoration:none;">Instagram: @bhada_maa</a></p>
            </div>
        </div>
        <div>
            <h3 style="color:#4ECDC4;font-size:13px;letter-spacing:1px;margin-bottom:16px;">FOR RENTERS</h3>
            <p style="margin:8px 0;"><a href="browse_items.php" style="color:#aaa;text-decoration:none;font-size:14px;">See all items</a></p>
            <p style="margin:8px 0;"><a href="#how" style="color:#aaa;text-decoration:none;font-size:14px;">How to rent</a></p>
        </div>
        <div>
            <h3 style="color:#4ECDC4;font-size:13px;letter-spacing:1px;margin-bottom:16px;">FOR OWNERS</h3>
            <p style="margin:8px 0;"><a href="seller/dashboard.php" style="color:#aaa;text-decoration:none;font-size:14px;">Seller Dashboard</a></p>
            <p style="margin:8px 0;"><a href="seller/add_item.php" style="color:#aaa;text-decoration:none;font-size:14px;">List an item</a></p>
        </div>
        <div>
            <h3 style="color:#4ECDC4;font-size:13px;letter-spacing:1px;margin-bottom:16px;">CONTACT</h3>
            <p style="color:#aaa;margin:8px 0;font-size:14px;">📞 +977-9800000001</p>
            <p style="color:#aaa;margin:8px 0;font-size:14px;">📞 +977-9800000002</p>
            <p style="margin:8px 0;"><a href="mailto:info@bhada-maa.com" style="color:#aaa;text-decoration:none;font-size:14px;">✉️ info@bhada-maa.com</a></p>
        </div>
    </div>
</section>

<footer style="background:#0a1a22;color:#555;text-align:center;padding:16px;font-size:13px;">
    © 2026 BHADA-MAA · Kathmandu, Nepal
</footer>
<script src="script.js"></script>
</body>
</html>