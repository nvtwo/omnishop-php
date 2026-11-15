<?php
require_once __DIR__ . '/auth.php';
$__user = current_user();
$__pageTitle = $pageTitle ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($__pageTitle) ?> · OmniShop</title>
<link rel="stylesheet" href="/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a class="logo" href="/index.php">Omni<span>Shop</span></a>
    <nav class="main-nav">
      <a href="/index.php">Home</a>
      <a href="/catalog.php">Catalog</a>
      <?php if ($__user && $__user['role'] === 'customer'): ?>
        <a href="/cart.php">Cart</a>
        <a href="/orders.php">My Orders</a>
      <?php endif; ?>
      <?php if ($__user && $__user['role'] === 'merchant'): ?>
        <a href="/merchant.php">Dashboard</a>
      <?php endif; ?>
    </nav>
    <div class="auth-area">
      <?php if ($__user): ?>
        <span class="user-pill"><?= h($__user['username']) ?> (<?= h($__user['role']) ?>)</span>
        <a class="btn btn-small" href="/logout.php">Logout</a>
      <?php else: ?>
        <a class="btn btn-small" href="/login.php">Login</a>
        <a class="btn btn-small btn-outline" href="/register.php">Register</a>
        <a class="btn btn-small btn-outline" href="/merchant_login.php">Merchant</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<main class="container page-main">
