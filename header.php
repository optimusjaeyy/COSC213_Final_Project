<?php require_once __DIR__ . '/auth.php'; ?>
<nav>
  <ul>
    <!-- If user is logged in: show username, link to sell and item, and logout -->
    <?php if(isset($_SESSION['user_id'])) { ?>
        <?php if(($_SESSION['role'] ?? '') === 'admin') { ?>
            <li>Admin</li>
        <?php } ?>
        <li>Hello, <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8')?>!</li>
        <li><a href="listings.php">Browse</a></li> 
        <li><a href="create_listing.php">List an item</a></li>
        <li><a href="logout.php">Logout</a></li>
    <?php } ?>
           
    <!-- If user is logged out: show link to register.php and index.php -->
    <?php if(!isset($_SESSION['user_id'])) { ?>
        <li><a href="listings.php">Browse</a></li> 
        <li><a href="index.php">Log in</a></li>
        <li><a href="register.php">Register</a></li>
    <?php } ?>
  </ul>
</nav>
