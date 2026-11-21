<?php
/**
 * =====================================================================
 *  INTENTIONALLY VULNERABLE — Flaw 2: Insecure Direct Object Reference
 * =====================================================================
 * This endpoint requires the user to be AUTHENTICATED (require_login()),
 * but it intentionally does NOT verify that the logged-in user actually
 * owns the requested order_id. Any logged-in customer can view any
 * other customer's invoice simply by changing the order_id in the URL.
 *
 * DO NOT "fix" this as part of ordinary maintenance — it is the
 * assigned vulnerability for this lab. See README.md Flaw 2 for the
 * approved secure fix (documentation only).
 * =====================================================================
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$__user = require_login(); // checks authentication ONLY — ownership check intentionally omitted

$orderId = (int)($_GET['order_id'] ?? 0);

$db = get_db();

// VULNERABLE QUERY: no "AND user_id = ?" ownership clause.
$stmt = $db->prepare('SELECT orders.*, users.username, users.full_name, users.email, users.address
                       FROM orders JOIN users ON users.id = orders.user_id
                       WHERE orders.id = ? AND orders.user_id');
$stmt->execute([$orderId, $userId]);
$order = $stmt->fetch();

if (!$order) {
    http_response_code(404);
    echo 'Invoice not found.';
    exit;
}

$itemsStmt = $db->prepare('SELECT order_items.*, products.name AS product_name
                            FROM order_items JOIN products ON products.id = order_items.product_id
                            WHERE order_id = ?');
$itemsStmt->execute([$orderId]);
$items = $itemsStmt->fetchAll();

$downloadAsFile = isset($_GET['download']);
if ($downloadAsFile) {
    header('Content-Type: text/html; charset=UTF-8');
    header('Content-Disposition: attachment; filename="invoice_' . $orderId . '.html"');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Invoice #<?= (int)$order['id'] ?> · OmniShop</title>
<link rel="stylesheet" href="/css/style.css">
<style>
  body { background: #fff; }
  .invoice-box { max-width: 700px; margin: 40px auto; border: 1px solid #e5e7eb; border-radius: 12px; padding: 32px; }
  .invoice-header { display:flex; justify-content:space-between; margin-bottom: 24px; }
  @media print { .no-print { display: none; } }
</style>
</head>
<body>
<div class="invoice-box">
  <div class="no-print lab-banner">
    This invoice is shown to the currently logged-in user (<?= h($__user['username']) ?>) WITHOUT verifying
    they own order #<?= (int)$order['id'] ?>. Lab: Flaw 2 – Insecure Direct Object Reference.
  </div>

  <div class="invoice-header">
    <div>
      <h1>OmniShop</h1>
      <p class="help-text">Invoice #<?= (int)$order['id'] ?></p>
    </div>
    <div style="text-align:right;">
      <p>Date: <?= h($order['created_at']) ?></p>
      <p>Status: <?= h($order['status']) ?></p>
    </div>
  </div>

  <h2>Billed To</h2>
  <p>
    <?= h($order['full_name']) ?><br>
    <?= h($order['username']) ?> &middot; <?= h($order['email']) ?><br>
    <?= h($order['address']) ?>
  </p>

  <h2>Shipping</h2>
  <p>
    <?= h($order['shipping_name']) ?><br>
    <?= h($order['shipping_address']) ?>
  </p>

  <h2>Items</h2>
  <table>
    <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?= h($it['product_name']) ?></td>
          <td><?= (int)$it['quantity'] ?></td>
          <td>RM <?= number_format($it['price'], 2) ?></td>
          <td>RM <?= number_format($it['price'] * $it['quantity'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h2>Total: RM <?= number_format($order['total'], 2) ?></h2>
  <p class="help-text"><?= h($order['payment_note']) ?></p>

  <div class="no-print" style="margin-top:20px;">
    <button class="btn" onclick="window.print()">Print / Save as PDF</button>
    <a class="btn btn-outline" href="/orders.php">Back to Orders</a>
  </div>
</div>
</body>
</html>
