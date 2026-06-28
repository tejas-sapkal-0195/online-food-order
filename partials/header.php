<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Food Ordering System</title>
  <link href="/css/style.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="<?php echo SITEURL; ?>">Food Ordering</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?php echo SITEURL; ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo SITEURL; ?>categories.php">Categories</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo SITEURL; ?>foods.php">Foods</a></li>
        <?php if (isset($_SESSION['customer_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo SITEURL; ?>cart.php">Cart</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo SITEURL; ?>profile.php">My Account</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo SITEURL; ?>logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo SITEURL; ?>login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo SITEURL; ?>register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">
<?php
if (isset($_SESSION['message'])) {
    echo '<div class="alert alert-info">' . htmlspecialchars($_SESSION['message']) . '</div>';
    unset($_SESSION['message']);
}
?>
