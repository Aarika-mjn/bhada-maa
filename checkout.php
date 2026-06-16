<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$pending = $_SESSION['pending_booking'] ?? null;
$msg = '';
$err = '';

if (!$pending) {
    header('Location: browse_items.php');
    exit;
}

$item_id = (int)$pending['item_id'];
$start = $pending['start_date'];
$end = $pending['end_date'];
$days = (int)$pending['days'];
$total = (float)$pending['total'];

// fetch item info
$stmt = $conn->prepare('SELECT id, title, price_per_day, image FROM items WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $item_id);
$stmt->execute();
$res = $stmt->get_result();
$item = $res->fetch_assoc();
$stmt->close();

if (!$item) {
    $err = 'Item not found.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    // finalize booking
    $buyer_id = $_SESSION['user_id'];
    $ins = $conn->prepare('INSERT INTO bookings (item_id, buyer_id, start_date, end_date, total_price) VALUES (?, ?, ?, ?, ?)');
    $ins->bind_param('iissd', $item_id, $buyer_id, $start, $end, $total);
    if ($ins->execute()) {
        $ins->close();
        unset($_SESSION['pending_booking']);
        $_SESSION['flash'] = 'Booking successful.';
        header('Location: buyer/my_bookings.php');
        exit;
    } else {
        $err = 'Failed to complete booking: ' . htmlspecialchars($ins->error);
        $ins->close();
    }
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Checkout</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;background:#f5f7fb;margin:0}
        .wrap{max-width:900px;margin:60px auto;padding:20px}
        .card{background:#fff;padding:20px;border-radius:8px;box-shadow:0 6px 18px rgba(17,24,39,0.06)}
        .row{display:flex;gap:20px}
        .col{flex:1}
        .img{max-width:220px}
        .btn{background:#2b7cff;color:#fff;padding:10px 14px;border-radius:6px;border:none;cursor:pointer}
        .muted{color:#6b7a89}
        table{width:100%;border-collapse:collapse}
        td,th{padding:8px;border-bottom:1px solid #efefef}
        .total{font-size:1.2rem;font-weight:700}
        .msg{padding:10px;margin-bottom:12px;border-radius:6px}
        .msg.error{background:#fff0f0;color:#8b1f1f;border:1px solid #f2c6c6}
    </style>
</head>
<body>

<div class="wrap">
    <div class="card">
        <h2>Checkout</h2>
        <?php if ($err): ?>
            <div class="msg error"><?php echo htmlspecialchars($err); ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col">
                <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                <p class="muted">Start: <?php echo htmlspecialchars($start); ?> — End: <?php echo htmlspecialchars($end); ?> (<?php echo $days; ?> days)</p>
                <table>
                    <tr><th>Price / day</th><td>Rs <?php echo htmlspecialchars($item['price_per_day']); ?></td></tr>
                    <tr><th>Days</th><td><?php echo $days; ?></td></tr>
                    <tr class="total"><th>Total</th><td>Rs <?php echo number_format($total,2); ?></td></tr>
                </table>
            </div>
            <div class="col" style="max-width:260px">
                <?php if (!empty($item['image']) && file_exists(__DIR__ . '/uploads/products/' . $item['image'])): ?>
                    <img src="uploads/products/<?php echo rawurlencode($item['image']); ?>" class="img" alt="">
                <?php else: ?>
                    <div class="muted">No image available</div>
                <?php endif; ?>
                <form method="post" style="margin-top:18px">
                    <button class="btn" name="checkout">Proceed to Checkout</button>
                </form>
                <div style="margin-top:8px"><a href="item_details.php?id=<?php echo $item_id; ?>" class="muted">Back to item</a></div>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<script src="script.js"></script>
