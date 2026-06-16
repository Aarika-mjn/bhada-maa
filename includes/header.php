<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>BHADA-MAA</title>

<link rel="stylesheet" href="../css/style.css">

<style>

body{
    margin:0;
    font-family:Arial,sans-serif;
}

header{
    background:#1A3A4A;
    color:white;
    padding:15px 30px;
}

header nav{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:24px;
    font-weight:bold;
}

.menu a{
    color:white;
    text-decoration:none;
    margin-left:20px;
}

.menu a:hover{
    color:#4ECDC4;
}

</style>

</head>

<body>

<header>

<nav>

<div class="logo">
BHADA-MAA
</div>

<div class="menu">

<a href="../index.php">Home</a>

<a href="../browse_items.php">Browse</a>

<a href="../contact.php">Contact</a>

<?php if(isset($_SESSION['user_id'])){ ?>

<a href="../logout.php">Logout</a>

<?php } else { ?>

<a href="../login.php">Login</a>

<a href="../signup.php">Register</a>

<?php } ?>

</div>

</nav>

</header>