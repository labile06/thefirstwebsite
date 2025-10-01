<?php

session_start();

$name = $_SESSION['name'] ?? null;
$alerts = $_SESSION['alerts'] ?? [];
$active_form = $_SESSION['active_form'] ?? '';

session_unset();

if ($name !== null) $_SESSION['name'] = $name;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Practical</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-container">
    <a href="#" class="logo">Car Dealer</a>
    <div class="nav-links">
      <a href="#" class="nav-link">Home</a>
      <a href="product.php" class="nav-link">Products</a>
      <a href="orderNow.php" class="nav-link">Order Now</a>
      <a href="payment.php" class="nav-link">Payment</a>
      <a href="contactUs.php" class="nav-link">Contact Us</a>
    </div>
    <form class="search-bar" action="product.php" method="GET">
  <input type="text" name="query" placeholder="Search..." required>
  <button type="submit">🔍</button>
</form>
      <a href="login.php" class="login-btn">Log In</a>
      <a href="register.php" class="register-btn">Register</a>
    </div>
  </div>
</nav> 

<!-- VIDEO BACKGROUND -->
<video autoplay muted loop id="bg-video">
  <source src="video.mp4" type="video/mp4">
</video>

<!-- PAGE CONTENT -->
<section class="content">
  <h1>Welcome to Ogaye's Car Dealer!</h1>
</section>

<!-- LATEST DEALS SECTION -->
<section class="latest-deals">
  <h2>🔥 Latest Deals</h2>
  <p>Grab our hottest offers before they're gone!</p>
  <div class="deal-buttons">
    <a href="product.php" class="btn shop-now">Shop Now</a>
    <a href="aboutUs.php" class="btn about-us">About Us</a>
  </div>
</section>

 <?php if (!empty($alerts)): ?>
<div class="alert-box">
  <?php foreach ($alerts as $alerts): ?>
  <div class="alert <?=$alert['type']; ?>">
    <i class='bx <?= $alert['type'] === 'success' ? ' bxr-check-circle': ' bxs-x-circle'?>'></i> 
    <span><?= $alerts['message']; ?></span>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<script src="script.js"></script>
  <!-- FOOTER -->
  <footer>
    <p>© 2025 Car products. All rights reserved.</p>
  </footer>
</body>
</html>
