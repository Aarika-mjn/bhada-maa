<?php
session_start();
include("db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$item_id = $_GET['id'];

$stmt = $conn->prepare('SELECT * FROM items WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $item_id);
$stmt->execute();
$res = $stmt->get_result();
$item = $res->fetch_assoc();
$stmt->close();

// fetch buyer info for phone number display
$buyer = null;
if (isset($_SESSION['user_id'])) {
    $uid = (int) $_SESSION['user_id'];
    $s2 = $conn->prepare('SELECT fullname, phone, email FROM users WHERE id = ? LIMIT 1');
    $s2->bind_param('i', $uid);
    $s2->execute();
    $r2 = $s2->get_result();
    $buyer = $r2->fetch_assoc();
    $s2->close();
}

if(isset($_POST['book']))
{
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];

    // basic validation
    if (!$start || !$end || strtotime($end) <= strtotime($start)) {
        $error = 'Please select valid start and end dates.';
    } else {
        $days = (strtotime($end) - strtotime($start)) / (60*60*24);
        if ($days < 1) $days = 1;
        $total = $days * $item['price_per_day'];

        // store pending booking in session and redirect to checkout
        $_SESSION['pending_booking'] = [
            'item_id' => $item_id,
            'start_date' => $start,
            'end_date' => $end,
            'days' => $days,
            'total' => $total
        ];

        header('Location: checkout.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Book Item - <?php echo htmlspecialchars($item['title'] ?? ''); ?></title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrap">
    <div class="booking-card">
        <div class="booking-row">
            <div class="booking-left">
                <?php if (!empty($item['image']) && file_exists(__DIR__ . '/uploads/products/' . $item['image'])): ?>
                    <img src="uploads/products/<?php echo rawurlencode($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                <?php else: ?>
                    <img src="uploads/Logo.png" alt="placeholder">
                <?php endif; ?>
            </div>

            <div class="booking-right">
                <h2><?php echo htmlspecialchars($item['title']); ?></h2>
                <div class="muted">Price: Rs <?php echo htmlspecialchars($item['price_per_day']); ?> / day</div>

                <?php if (!empty($error)): ?>
                    <div class="form-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST">
                    <label class="booking-label" for="start_date">Start Date</label>
                    <input class="booking-input" id="start_date" type="date" name="start_date" min="<?php echo date('Y-m-d'); ?>" required>

                    <label class="booking-label" for="end_date">End Date</label>
                    <input class="booking-input" id="end_date" type="date" name="end_date" min="<?php echo date('Y-m-d'); ?>" required>

                    <div style="margin-top:14px">
                        <button class="btn-primary" name="book">Proceed to Checkout</button>
                        <a href="item_details.php?id=<?php echo $item_id; ?>" style="margin-left:12px" class="muted">Back to item</a>
                    </div>
                </form>

                <div class="booking-info">
                    <strong>Your details</strong>
                    <div class="muted">Name: <?php echo htmlspecialchars($buyer['fullname'] ?? ''); ?></div>
                    <div class="muted">Phone: <?php echo htmlspecialchars($buyer['phone'] ?? 'Not provided'); ?></div>
                    <div class="muted">Email: <?php echo htmlspecialchars($buyer['email'] ?? ''); ?></div>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>

<script src="script.js"></script>