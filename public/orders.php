<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$__user = require_role('customer');
$pageTitle = 'My Orders';

$stmt = get_db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$__user['id']]);
$orders = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<h1>My Orders</h1>

<?php if (empty($orders)): ?>
  <p>You have no orders yet. <a href="/catalog.php">Start shopping</a>.</p>
<?php else: ?>
  <table>
    <thead><tr><th>Order #</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td>#<?= (int)$o['id'] ?></td>
          <td><?= h($o['created_at']) ?></td>
          <td>RM <?= number_format($o['total'], 2) ?></td>
          <td><?= h($o['status']) ?></td>
          <td><a class="btn btn-small btn-outline" href="/invoice.php?order_id=<?= (int)$o['id'] ?>">View Invoice</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>
