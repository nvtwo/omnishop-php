<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$__user = require_role('customer');
$pageTitle = 'Your Cart';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = []; // product_id => qty
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = (int)($_POST['product_id'] ?? 0);

    if ($action === 'add') {
        $qty = max(1, (int)($_POST['qty'] ?? 1));
        $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $qty;
    } elseif ($action === 'remove') {
        unset($_SESSION['cart'][$productId]);
    } elseif ($action === 'update') {
        $qty = max(0, (int)($_POST['qty'] ?? 0));
        if ($qty === 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            $_SESSION['cart'][$productId] = $qty;
        }
    }
    header('Location: /cart.php');
    exit;
}

$items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = get_db()->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $productsById = [];
    foreach ($stmt->fetchAll() as $p) {
        $productsById[$p['id']] = $p;
    }
    foreach ($_SESSION['cart'] as $pid => $qty) {
        if (!isset($productsById[$pid])) continue;
        $p = $productsById[$pid];
        $lineTotal = $p['price'] * $qty;
        $total += $lineTotal;
        $items[] = ['product' => $p, 'qty' => $qty, 'line_total' => $lineTotal];
    }
}

require __DIR__ . '/../includes/header.php';
?>

<h1>Your Cart</h1>

<?php if (empty($items)): ?>
  <p>Your cart is empty. <a href="/catalog.php">Browse products</a>.</p>
<?php else: ?>
  <table>
    <thead>
      <tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr>
    </thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?= h($it['product']['name']) ?></td>
          <td>RM <?= number_format($it['product']['price'], 2) ?></td>
          <td>
            <form method="post" action="/cart.php" style="display:flex;gap:6px;">
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="product_id" value="<?= (int)$it['product']['id'] ?>">
              <input type="number" name="qty" value="<?= (int)$it['qty'] ?>" min="0" max="50" style="width:70px;">
              <button type="submit" class="btn btn-small btn-outline">Update</button>
            </form>
          </td>
          <td>RM <?= number_format($it['line_total'], 2) ?></td>
          <td>
            <form method="post" action="/cart.php">
              <input type="hidden" name="action" value="remove">
              <input type="hidden" name="product_id" value="<?= (int)$it['product']['id'] ?>">
              <button type="submit" class="btn btn-small btn-danger">Remove</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h2>Total: RM <?= number_format($total, 2) ?></h2>
  <a class="btn" href="/checkout.php">Proceed to Checkout</a>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
