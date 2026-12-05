<?php

require_once 'auth.php';
require_login();
require_once __DIR__ . '/db.php';


$categories = db_all($conn, 'SELECT id, name FROM categories ORDER BY name');

$errors = [];
$title = '';
$desc = '';
$price = 0;
$category_id = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $category_id = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT) ?: 0;

    //error checks
    if (mb_strlen($title, 'UTF-8') < 3 || mb_strlen($title, 'UTF-8') > 255) {
        $errors[] = "Title must be 3 to 255 characters";
    }
    if (mb_strlen($desc, 'UTF-8') < 10 || mb_strlen($desc, 'UTF-8') > 2000) {
        $errors[] = "Description must be 10 to 2000 characters";
    }
    if ($price === false || $price === null || $price < 0 || $price > 9999.99) {
        $errors[] = "Price range must be within $0 to $9999.99";
    }

    $category = db_one($conn, 'SELECT id FROM categories WHERE id = ?', 'i', [$category_id]);
    if (!$category) {
        $errors[] = "Please select a valid category";
    }

    // *big section: file upload checks & builds temp filename, does not check actual file yet
    $newName = null; //temp
    $file = $_FILES['photo'] ?? null;

    // safeguard: the checks inside would only be run if the user actually chose a file
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            //any error code besides err okay
            $errors[] = 'Photo upload failed, please try again';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Photo exceeds 2 MB limit';
        } else {
            // MIME - Multipurpose Internet Mail Extensions
            // used to identify content types
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            $allowed = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowed[$mime])) {
                $errors[] = 'Photo must be: .jpg, .png, or .webp';
            } else {
                $newName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
            }
        }

    }

    if (empty($errors)) {
        $imgPath = null;
        if ($newName !== null) {
            // if false, it means that php couldnt save the file in the permanent spot
            // while the temp file would be deleted bc of the move...
            if (
                move_uploaded_file(
                    $file['tmp_name'],
                    __DIR__ . '/uploads/' . $newName
                )
            ) {
                $imgPath = 'uploads/' . $newName;
            } else {
                $errors[] = 'Could not save the photo. Please try again';
            }
        }

        db_exec(
            $conn,
            'INSERT INTO listings(seller_id, category_id, title, description, price, img_path) 
            VALUES(?, ?, ?, ?, ?, ?)',
            'iissds',
            [$_SESSION['user_id'], $category_id, $title, $desc, $price, $imgPath]
        );
        header("Location: listing_details.php?id=" . $conn->insert_id);
        exit();
    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create or Edit a Listing</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php require __DIR__ . '/header.php'; ?>
    <main>
        <p><a href="listings.php">&larr; Back to Browsing</a></p>

        <h1>Listing Editor</h1>
        <?php if (!empty($errors)) { ?>
            <ul>
                <?php foreach ($errors as $err) { ?>
                    <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                <?php } ?>
            </ul>
        <?php } ?>

        <form method="POST" action="create_listing.php" enctype="multipart/form-data">
            <fieldset>
                <legend>Create A Listing</legend>

                <p>
                    <label for="title-e">Set Title For Item</label><br>
                    <input name="title" id="title-e" type="text" placeholder="e.g. CMNS 113 textbook"
                        value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>">
                </p><br><br>

                <p>
                    <label for="desc-e">Describe Item</label><br>
                    <textarea name="description" id="desc-e"
                        placeholder="..."><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></textarea>
                </p><br><br>

                <p>
                    <label for="price-e">Set Item Price</label><br>
                    <input name="price" id="price-e" type="number" step="0.01" placeholder="67.67"
                        value="<?= htmlspecialchars((string) $price, ENT_QUOTES, 'UTF-8') ?>">
                </p><br><br>

                <p>
                    <label for="category-e">Categories</label><br>
                    <select name="category_id" id="category-e">
                        <?php foreach ($categories as $c) { ?>
                            <option value="<?= (int) $c['id'] ?>">
                                <?= htmlspecialchars($c['name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php } ?>
                    </select>
                </p><br><br>
                <p>
                    <label for="photo-e">Upload Item Photo</label><br>
                    <input name="photo" id="photo-e" type="file" accept="image/*">
                </p>
                <button type="submit">Create Listing</button>
            </fieldset>
        </form>
    </main>
</body>

</html>