<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Merchant Login';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = get_db()->prepare('SELECT * FROM users WHERE username = ? AND role = "merchant"');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        login_user($user);
        header('Location: /merchant.php');
        exit;
    } else {
        $error = 'Invalid merchant username or password.';
    }
}

require __DIR__ . '/../includes/header.php';
?>

<h1>Merchant Login</h1>
<div class="form-card">
  <?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>
  <div class="alert alert-info">Demo merchant account: <strong>merchant1</strong>, password <strong>MerchantPass123!</strong></div>
  <form method="post" action="/merchant_login.php">
    <div class="form-group">
      <label for="username">Merchant username</label>
      <input type="text" id="username" name="username" required>
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
    </div>
    <button type="submit" class="btn" style="width:100%">Log in</button>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
