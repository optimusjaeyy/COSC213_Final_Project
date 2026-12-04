<?php
// Start the session and check if 'user_id' is set in $_SESSION.
// If the user is already logged in, redirect to listings.php and exit.
session_start();
if(isset($_SESSION['user_id'])){
    header("Location: listings.php");
    exit();
}
$message = $_GET['message'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OC Campus Marketplace</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require __DIR__ . '/header.php'; ?>
    <main>
        <?php // outputs if there is a message
            if(!empty($message)){
                echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
            } 
        ?>
        
        <h1>OC Campus Marketplace</h1>
        <form action="login.php" method="POST">
            <fieldset>
                <legend>Please login to your account</legend>
                <p>
                    <label for="login_user">Username or Email: </label>
                    <input type="text" id="login_user" name="user" required> 
                </p>
                <p>
                    <label for="login_password">Password:</label>
                    <input type="password" id="login_password" name="password" required>
                </p>
                <p>
                    <button type="submit">Log In</button>
                </p>
            </fieldset>
        </form>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </main>
</body>
</html>