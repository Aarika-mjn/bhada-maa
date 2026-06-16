<?php

session_start();
include("db.php");

$error = '';

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    /* Fetch user by email only, then verify password hash */
    $stmt = mysqli_prepare($conn, "SELECT id, role, fullname, password FROM users WHERE email = ? LIMIT 1");
    if($stmt){
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if($result && mysqli_num_rows($result) === 1){
            $user = mysqli_fetch_assoc($result);

            if(password_verify($password, $user['password'])){
                /* Use user_id key to match other pages */
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['fullname'];

                if($user['role'] === "buyer"){
                    header("Location: index.php");
                    exit;
                } elseif($user['role'] === "seller"){
                    header("Location: seller/dashboard.php");
                    exit;
                } else {
                    header("Location: admin/admin_dashboard.php");
                    exit;
                }
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            $error = 'Invalid email or password.';
        }

        mysqli_stmt_close($stmt);
    } else {
        $error = 'Server error. Please try again later.';
    }


}

?>

<!DOCTYPE html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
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

<div class="form-container">

    <h2>Login</h2>


    <?php if(!empty($error)): ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="email"
               name="email"
               placeholder="Email"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit" name="login">
            Login
        </button>

    </form>

    <p>
        Don't have an account?
        <a href="signup.php">Sign Up</a>
    </p>

</div>

</body>
</html>

<script src="script.js"></script>