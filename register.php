<?php

session_start();

// User is already logged in so redirect them to listings.php
if(isset($_SESSION['user_id'])){
    header("Location: listings.php");
    exit();
}

// Include database connection
require_once __DIR__ . '/db.php';

$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form inputs and validate
    $username = trim(filter_input(INPUT_POST, 'username') ?? '');
    $email   = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if($username === ''){
        $errors[] = 'Username is required.';
    } elseif (str_contains($username, '@')){
        $errors[] = 'Username cannot contain "@".';
    } elseif (strlen($username) > 50){
        $errors[] = 'Username must be 50 characters or fewer';
    }

    if( !filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = 'Please enter a valid email address';
    }

    if(strlen($password) < 8){
        $errors[] = 'Password must be at least 8 characters';
    }

    if(empty($errors)) {
        // Check if username or email already exists using a prepared statement
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ? OR email = ?");
        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = 'Username or Email is already taken.';
        }
        mysqli_stmt_close($stmt);
    }

    if(empty($errors)){
        // Hash the password securely
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert the record using a prepared statement
        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $username, $email ,$hashed_password);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: index.php?message=" . urlencode("Account created. Please log in."));
        exit();
    }

}

// Close database connection
mysqli_close($conn);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Campus Marketplace</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require __DIR__ . '/header.php'; ?>
    <main>
        <?php if (!empty($errors)){ ?>
            <ul>
                <?php foreach ($errors as $error){ ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php } ?>
            </ul>
        <?php } ?>

        <h1>Register to OC Campus Marketplace</h1>
        <form action="register.php" method="POST">
            <fieldset>
                <legend>Please create your account</legend>
                <p>
                    <label for="reg_username">Username:</label>
                    <input type="text" id="reg_username" name="username" required 
                    value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>">
                    <span id="username-status"></span>
                </p>
                <p>
                    <label for="email">Email:</label>
                    <input type="text" id="email" name="email" required
                    value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
                </p>
                <p>
                    <label for="reg_password">Password:</label>
                    <input type="password" id="reg_password" name="password" required>
                </p>
                <p>
                    <button type="submit">Register</button>
                </p>
            </fieldset>
        </form>

        <p>Already have an account? <a href="index.php">Log in here</a></p>
        <script src="js/check_username.js"></script>
    </main>
</body>
</html>