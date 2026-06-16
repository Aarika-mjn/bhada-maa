<?php
header('Content-Type: application/json; charset=utf-8');
include('db.php');

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if($q === ''){
    echo json_encode([]);
    exit;
}

$like = "%" . $q . "%";

$stmt = mysqli_prepare($conn, "SELECT id, title, price_per_day, image FROM items WHERE title LIKE ? OR description LIKE ? LIMIT 10");
if(!$stmt){
    echo json_encode([]);
    exit;
}

mysqli_stmt_bind_param($stmt, 'ss', $like, $like);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$out = [];
while($row = mysqli_fetch_assoc($res)){
    $out[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'price' => $row['price_per_day'],
        'image' => $row['image']
    ];
}

echo json_encode($out);
exit;

?>