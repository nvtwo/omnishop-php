<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$__user = require_role('merchant');
$pageTitle = 'Merchant Dashboard';

$db = get_db();
$orderCount = $db->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$revenue = $db->query('SELECT COALESCE(SUM(total),0) FROM orders')->fetchColumn();
$recentOrders = $db->query('SELECT orders.*, users.username FROM orders JOIN users ON users.id = orders.user_id ORDER BY orders.created_at DESC LIMIT 10')->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<h1>Merchant Dashboard</h1>
<p class="subtitle">Welcome back, <?= h($__user['full_name'] ?: $__user['username']) ?>.</p>

<div class="two-col">
  <div class="card">
    <h2 style="margin-top:0;">Total Orders</h2>
    <p style="font-size:2rem;font-weight:700;"><?= (int)$orderCount ?></p>
  </div>
  <div class="card">
    <h2 style="margin-top:0;">Total Revenue</h2>
    <p style="font-size:2rem;font-weight:700;">RM <?= number_format($revenue, 2) ?></p>
  </div>
</div>

<div class="card">
  <h2 style="margin-top:0;">Quick Links</h2>
  <p>
    <a class="btn btn-outline btn-small" href="/merchant_upload_avatar.php">Upload Avatar</a>
    <a class="btn btn-outline btn-small" href="/merchant_settings.php">Bank Account Settings</a>
    <a class="btn btn-outline btn-small" href="/demos/index.html">Vulnerability Demos</a>
  </p>
</div>

<h2>Recent Orders (All Customers)</h2>
<table>
  <thead><tr><th>Order #</th><th>Customer</th><th>Date</th><th>Total</th></tr></thead>
  <tbody>
    <?php foreach ($recentOrders as $o): ?>
      <tr>
        <td>#<?= (int)$o['id'] ?></td>
        <td><?= h($o['username']) ?></td>
        <td><?= h($o['created_at']) ?></td>
        <td>RM <?= number_format($o['total'], 2) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require __DIR__ . '/../includes/footer.php'; ?>
