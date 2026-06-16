<?php
$host     = getenv('DB_HOST') ?: 'db';
$dbname   = getenv('DB_NAME') ?: 'bhadaa_maa';
$user     = getenv('DB_USER') ?: 'bhadaa_user';
$password = getenv('DB_PASS') ?: 'bhadaa_password';

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>