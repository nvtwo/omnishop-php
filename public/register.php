<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$pageTitle = 'Register';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $fullName = trim($_POST['full_name'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($username === '' || $email === '' || $password === '') {
        $error = 'Username, email and password are required.';
    } else {
        $db = get_db();
        $check = $db->prepare('SELECT id FROM users WHERE username = ?');
        $check->execute([$username]);
        if ($check->fetch()) {
            $error = 'That username is already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare('INSERT INTO users (username, email, password_hash, role, full_name, address) VALUES (?, ?, ?, "customer", ?, ?)');
            $stmt->execute([$username, $email, $hash, $fullName, $address]);
            $userId = $db->lastInsertId();

            $u = $db->prepare('SELECT * FROM users WHERE id = ?');
            $u->execute([$userId]);
            login_user($u->fetch());

            header('Location: /index.php');
            exit;
        }
    }
}

require __DIR__ . '/../includes/header.php';
?>

<h1>Create a Customer Account</h1>
<div class="form-card">
  <?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>
  <form method="post" action="/register.php">
    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required>
    </div>
    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
    </div>
    <div class="form-group">
      <label for="full_name">Full name</label>
      <input type="text" id="full_name" name="full_name">
    </div>
    <div class="form-group">
      <label for="address">Shipping address</label>
      <textarea id="address" name="address" rows="2"></textarea>
    </div>
    <button type="submit" class="btn" style="width:100%">Register</button>
  </form>
  <p class="help-text" style="margin-top:14px;">Already have an account? <a href="/login.php">Log in</a></p>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
