<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Login';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = get_db()->prepare('SELECT * FROM users WHERE username = ? AND role = "customer"');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        login_user($user);
        header('Location: /index.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}

require __DIR__ . '/../includes/header.php';
?>

<h1>Customer Login</h1>
<div class="form-card">
  <?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>
  <div class="alert alert-info">Demo accounts: <strong>alice</strong> / <strong>bob</strong> / <strong>carol</strong>, password <strong>Password123!</strong></div>
  <form method="post" action="/login.php">
    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required>
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
    </div>
    <button type="submit" class="btn" style="width:100%">Log in</button>
  </form>
  <p class="help-text" style="margin-top:14px;">No account? <a href="/register.php">Register</a></p>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
