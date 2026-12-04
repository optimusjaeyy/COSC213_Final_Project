<?php require_once __DIR__ . '/auth.php'; ?>
<header class="site-header">
  <a href="listings.php" id="header-text">OC Campus Marketplace</a>

  <nav>
    <ul class="nav-list">
      <!-- If user is logged in: show username, link to sell and item, and logout -->
      <?php if (isset($_SESSION['user_id'])) { ?>
        <?php if (($_SESSION['role'] ?? '') === 'admin') { ?>
          <li class="nav-text">Admin</li>
        <?php } ?>
        <li class="nav-text">Hello, <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>!</li>
        <li><a class="nav-link" href="listings.php">Browse</a></li>
        <li><a class="nav-link" href="create_listing.php">List an item</a></li>
        <li><a class="nav-link" href="logout.php">Logout</a></li>
      <?php } ?>

      <!-- If user is logged out: show link to register.php and index.php -->
      <?php if (!isset($_SESSION['user_id'])) { ?>
        <li><a class="nav-link" href="listings.php">Browse</a></li>
        <li><a class="nav-link" href="index.php">Log in</a></li>
        <li><a class="nav-link" href="register.php">Register</a></li>
      <?php } ?>
    </ul>
  </nav>
</header>