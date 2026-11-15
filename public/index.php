<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Home';
$stmt = get_db()->query('SELECT * FROM products ORDER BY created_at DESC LIMIT 8');
$products = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<section class="hero">
  <h1>Welcome to OmniShop</h1>
  <p class="subtitle">Your everyday marketplace for gadgets, home goods, and more.</p>
  <a class="btn" href="/catalog.php">Browse Catalog</a>
</section>

<h2>Featured Products</h2>
<div class="product-grid">
  <?php foreach ($products as $p): ?>
    <a class="product-card" href="/product.php?id=<?= (int)$p['id'] ?>">
      <div class="product-thumb">
        <img
          class="product-image"
          src="/images/products/<?= rawurlencode($p['image']) ?>"
          alt="<?= h($p['name']) ?>"
          loading="lazy"
        >
      </div>
      <p class="product-name"><?= h($p['name']) ?></p>
      <p class="product-category"><?= h($p['category']) ?></p>
      <p class="product-price">RM <?= number_format($p['price'], 2) ?></p>
    </a>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
