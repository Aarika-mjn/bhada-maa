<?php
// Diagnostic page: Lists items and checks image file existence
include 'db.php';

function fmtPerms($file){
    if (!file_exists($file)) return 'missing';
    return substr(sprintf('%o', fileperms($file)), -4) . (is_readable($file) ? ' (r)' : ' (no r)');
}

$rows = [];
$res = $conn->query("SELECT id, title, image FROM items ORDER BY id DESC LIMIT 200");
if ($res) {
    while ($r = $res->fetch_assoc()) $rows[] = $r;
}

$uploadsDir = __DIR__ . '/uploads/products/';
$listing = [];
if (is_dir($uploadsDir)){
    $files = scandir($uploadsDir);
    foreach($files as $f) if ($f !== '.' && $f !== '..') $listing[] = $f;
}

?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Image debug</title>
    <style>body{font-family:Arial,Helvetica,sans-serif;padding:18px}table{border-collapse:collapse;width:100%}td,th{border:1px solid #ddd;padding:8px}th{background:#f5f5f5;text-align:left}</style>
</head>
<body>
    <h1>Image debug</h1>
    <p>This page shows DB image filenames and whether the corresponding file exists under <code>uploads/products/</code>.</p>

    <h2>Uploads directory listing (uploads/products)</h2>
    <?php if (empty($listing)): ?>
        <p><em>uploads/products/ is empty or missing.</em></p>
    <?php else: ?>
        <ul>
            <?php foreach($listing as $f): ?>
                <li><?php echo htmlspecialchars($f); ?> — <?php echo htmlspecialchars(fmtPerms($uploadsDir . $f)); ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <h2>Items table (first 200)</h2>
    <table>
        <thead><tr><th>ID</th><th>Title</th><th>Image filename</th><th>File exists?</th><th>Preview / Link</th></tr></thead>
        <tbody>
        <?php foreach($rows as $r):
            $img = $r['image'];
            $path = $uploadsDir . $img;
            $exists = ($img && is_file($path));
            $url = 'uploads/products/' . rawurlencode($img);
        ?>
            <tr>
                <td><?php echo (int)$r['id']; ?></td>
                <td><?php echo htmlspecialchars($r['title']); ?></td>
                <td><?php echo htmlspecialchars($img); ?></td>
                <td><?php echo $exists ? 'YES (' . htmlspecialchars(fmtPerms($path)) . ')' : 'NO'; ?></td>
                <td>
                    <?php if ($exists): ?>
                        <a href="<?php echo $url; ?>" target="_blank">Open</a>
                        &nbsp;|&nbsp;<img src="<?php echo $url; ?>" style="height:48px;vertical-align:middle">
                    <?php else: ?>
                        <span style="color:#999">missing</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
