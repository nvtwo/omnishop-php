<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$__user = require_role('customer');
$pageTitle = 'Checkout';

if (empty($_SESSION['cart'])) {
    header('Location: /cart.php');
    exit;
}

$ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = get_db()->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);
$productsById = [];
foreach ($stmt->fetchAll() as $p) {
    $productsById[$p['id']] = $p;
}

$items = [];
$total = 0;
foreach ($_SESSION['cart'] as $pid => $qty) {
    if (!isset($productsById[$pid])) continue;
    $p = $productsById[$pid];
    $lineTotal = $p['price'] * $qty;
    $total += $lineTotal;
    $items[] = ['product' => $p, 'qty' => $qty, 'line_total' => $lineTotal];
}

$placedOrderId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = get_db();
    $db->beginTransaction();
    $stmt = $db->prepare('INSERT INTO orders (user_id, total, shipping_name, shipping_address, payment_note) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([
        $__user['id'],
        $total,
        $__user['full_name'] ?: $__user['username'],
        $__user['address'] ?: 'No address on file',
        'Dummy payment: Visa **** **** **** 4242 (test data only)',
    ]);
    $orderId = $db->lastInsertId();

    $itemStmt = $db->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
    foreach ($items as $it) {
        $itemStmt->execute([$orderId, $it['product']['id'], $it['qty'], $it['product']['price']]);
    }
    $db->commit();

    $_SESSION['cart'] = [];
    $placedOrderId = $orderId;
}

require __DIR__ . '/../includes/header.php';
?>

<?php if ($placedOrderId): ?>
  <div class="alert alert-success">Order #<?= (int)$placedOrderId ?> placed successfully!</div>
  <a class="btn" href="/orders.php">View My Orders</a>
<?php else: ?>
  <h1>Checkout</h1>
  <p class="subtitle">Review your order before confirming (dummy payment, no real charge).</p>

  <table>
    <thead><tr><th>Product</th><th>Qty</th><th>Subtotal</th></tr></thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?= h($it['product']['name']) ?></td>
          <td><?= (int)$it['qty'] ?></td>
          <td>RM <?= number_format($it['line_total'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <h2>Total: RM <?= number_format($total, 2) ?></h2>

  <form method="post" action="/checkout.php">
    <p class="help-text">Shipping to: <?= h($__user['address'] ?: 'No address on file') ?></p>
    <p class="help-text">Payment: Dummy card ending 4242 (no real payment gateway is used).</p>
    <button type="submit" class="btn">Place Order</button>
  </form>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
