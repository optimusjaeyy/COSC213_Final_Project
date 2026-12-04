<?php
session_start();
require_once __DIR__ . '/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$sql = "SELECT l.id, l.title, l.price, l.status, 
            l.description, l.img_path, l.created_at,
            l.seller_id,
            u.username AS seller,
            c.name AS category
        FROM listings l
        INNER JOIN users u ON u.id = l.seller_id
        INNER JOIN categories c ON c.id = l.category_id
        WHERE l.id = ?";

$l = db_one($conn, $sql, 'i', [$id]);

//null if nothing matches
if (!$l) {
    http_response_code(404);
    exit('Listing not found.');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($l['title'], ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php require __DIR__ . '/header.php'; ?>
    <main>
        <p><a href="listings.php">&larr; Back to Browsing</a></p>

        <h1><?= htmlspecialchars($l['title'], ENT_QUOTES, 'UTF-8') ?></h1>

        <?php if ($l['img_path']) { ?>
            <img src="<?= htmlspecialchars($l['img_path'], ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($l['title'], ENT_QUOTES, 'UTF-8') ?>">
        <?php } ?>

        <p><em>Price:</em> <?= '$' . number_format($l['price'], 2) ?></p>
        <p><em>Status:</em> <?= htmlspecialchars($l['status'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><em>Posted on:</em> <?= date('M j, Y', strtotime($l['created_at'])) ?></p>
        <p><em>Category:</em> <?= htmlspecialchars($l['category'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><em>Seller:</em> <?= htmlspecialchars($l['seller'], ENT_QUOTES, 'UTF-8') ?></p>

        <h2><em>Description:</em></h2>
        <p><?= nl2br(htmlspecialchars($l['description'] ?? '', ENT_QUOTES, 'UTF-8')) ?></p>
    </main>
</body>

</html>