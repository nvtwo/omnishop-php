<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Catalog';

$categories = get_db()->query('SELECT DISTINCT category FROM products ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);

require __DIR__ . '/../includes/header.php';
?>

<h1>Product Catalog</h1>
<p class="subtitle">Filter, search, and sort products below.</p>

<div class="filter-bar">
  <select id="categoryFilter">
    <option value="all">All categories</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= h($c) ?>"><?= h($c) ?></option>
    <?php endforeach; ?>
  </select>

  <input type="text" id="searchInput" placeholder="Search products...">

  <select id="sortSelect">
    <option value="name">Name (A-Z)</option>
    <option value="price_asc">Price: Low to High</option>
    <option value="price_desc">Price: High to Low</option>
  </select>
</div>

<div id="productGrid" class="product-grid"></div>

<script src="/js/catalog.js"></script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
