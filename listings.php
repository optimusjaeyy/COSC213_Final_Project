<?php
session_start();
require_once __DIR__ . '/db.php';

$sql = "SELECT l.id, l.title, l.price, l.status, l.img_path,
            u.username AS seller,
            c.name AS category
        FROM listings l
        INNER JOIN users u ON u.id = l.seller_id
        INNER JOIN categories c ON c.id = l.category_id
        ORDER BY l.created_at DESC
            ";

$listings = db_all($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse | OC Marketplace</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php require __DIR__ . '/header.php'; ?>
    <h1>Browse Listings</h1>

    <div class="listing-grid">
        <?php foreach ($listings as $l) { ?>
            <tr>
                <td><a href="one-listing.php?id=<?= (int) $l['id'] ?>">
                        <?= htmlspecialchars($l['title'], ENT_QUOTES, 'UTF-8') ?></a></td>
                <td><?= "$" . number_format($l['price'], 2) ?></td>
                <td><?= htmlspecialchars($l['seller'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($l['category'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <article class="listing-card">
                <?php if (!empty($l['img_path'])) { ?>
                    <img src="<?= htmlspecialchars($l['img_path'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="photo of <?= htmlspecialchars($l['title'], ENT_QUOTES, 'UTF-8') ?>">
                <?php } ?>
                <h2><a
                        href="listing.php?id=<?= (int) $l['id'] ?>"><?= htmlspecialchars($l['title'], ENT_QUOTES, 'UTF-8') ?></a>
                </h2>
                <p><?= "$" . number_format($l['price'], 2) ?></p>
                <p>Seller: <?= htmlspecialchars($l['seller'], ENT_QUOTES, 'UTF-8') ?></p>
                <p>Category: <?= htmlspecialchars($l['category'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php if ($l['status'] === 'sold') { ?>
                    <p>SOLD</p>
                <?php } ?>

            </article>
        <?php } ?>
    </div>
</body>

</html>