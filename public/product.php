<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Product';

$id = (int)($_GET['id'] ?? 0);
$stmt = get_db()->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();

require __DIR__ . '/../includes/header.php';

if (!$product) {
    echo '<div class="alert alert-error">Product not found.</div>';
    require __DIR__ . '/../includes/footer.php';
    exit;
}
?>

<div class="two-col">
  <div>
    <div class="product-thumb product-detail-thumb">
      <?php if (!empty($product['image'])): ?>
        <img
          class="product-image"
          src="/images/products/<?= rawurlencode($product['image']) ?>"
          alt="<?= h($product['name']) ?>"
          loading="lazy"
        >
      <?php else: ?>
        <span>🛍️</span>
      <?php endif; ?>
    </div>
  </div>
  <div>
    <span class="badge"><?= h($product['category']) ?></span>
    <h1><?= h($product['name']) ?></h1>
    <p class="product-price" style="font-size:1.4rem;">RM <?= number_format($product['price'], 2) ?></p>
    <p><?= h($product['description']) ?></p>

    <?php if ($__user && $__user['role'] === 'customer'): ?>
      <form method="post" action="/cart.php">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
        <label for="qty">Quantity</label>
        <input type="number" id="qty" name="qty" value="1" min="1" max="20" style="width:90px;margin-bottom:12px;">
        <br>
        <button type="submit" class="btn">Add to Cart</button>
      </form>
    <?php else: ?>
      <p class="help-text"><a href="/login.php">Log in</a> as a customer to add this product to your cart.</p>
    <?php endif; ?>
  </div>
</div>

<!--
  =====================================================================
   INTENTIONALLY VULNERABLE — Flaw 1: DOM-Based XSS
  =====================================================================
   The box below reads a user-controlled value from the URL fragment
   (location.hash), e.g. product.php#comment=<img src=x onerror=alert(1)>,
   and writes it into the DOM via innerHTML with NO sanitization. The
   fragment never reaches the server (it's client-side only), which is
   exactly why DOM XSS can be missed by server-side input validation.

   DO NOT "fix" this as part of ordinary maintenance — it is the
   assigned vulnerability for this lab. See README.md Flaw 1 for the
   approved secure fix (documentation only).
  =====================================================================
-->
<div class="card">
  <h2>Customer Note / Comment Preview</h2>
  <p class="help-text">Paste a note in the URL fragment to preview it, e.g.
    <code>#comment=Great product!</code></p>
  <div id="commentPreview"></div>
</div>

<script src="/js/product.js"></script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
