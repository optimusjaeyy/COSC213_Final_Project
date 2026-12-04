<?php
session_start();
require_once __DIR__ . '/db.php';

$sql = "SELECT l.id, l.title, l.price, l.status,
            u.username AS seller,
            c.name AS category
        FROM listings l
        INNER JOIN users u ON u.id = l.seller_id
        INNER JOIN categories c ON c.id = l.category_id
        ORDER BY l.created_at DESC;
            ";

$listings = db_all($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse | OC Marketplace</title>
</head>

<body>
    <?php require __DIR__ . '/header.php'; ?>
    <h1>Browse Listings</h1>
    <table border="1" cellpadding="6">
        <tr>
            <th>Title</th>
            <th>Price</th>
            <th>Seller</th>
            <th>Category</th>
        </tr>
        <?php foreach ($listings as $l) { ?>
            <tr>
                // Data from listings are displayed in rows
                <td><a href="one-listing.php?id=<?= (int) $l['id'] ?>">
                        <?= htmlspecialchars($l['title'], ENT_QUOTES, 'UTF-8') ?></a></td>
                <td><?= "$" . number_format($l['price'], 2) ?></td>
                <td><?= htmlspecialchars($l['seller'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($l['category'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>