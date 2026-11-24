<?php
/**
 * =====================================================================
 *  INTENTIONALLY VULNERABLE — Flaw 6: Cross-Site Request Forgery (CSRF)
 * =====================================================================
 * This authenticated POST endpoint updates the logged-in merchant's
 * dummy bank account details based solely on the PHP session cookie.
 * It intentionally:
 *   - includes NO CSRF token in the form or verification on submit,
 *   - performs NO Origin/Referer header validation,
 *   - relies entirely on the browser automatically attaching the
 *     session cookie to cross-site requests.
 *
 * A malicious external page can therefore auto-submit a hidden form to
 * this endpoint, and if a merchant with an active OmniShop session
 * visits that page, their bank details are silently changed.
 *
 * DO NOT "fix" this as part of ordinary maintenance — it is the
 * assigned vulnerability for this lab. See README.md Flaw 6 for the
 * approved secure fix (documentation only) and public/demos/csrf_poc.html
 * for the harmless local proof-of-concept page.
 * =====================================================================
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$__user = require_role('merchant');
$pageTitle = 'Bank Account Settings';

// Generate a CSRF token for the authenticated merchant's session.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$db = get_db();
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validate CSRF token before processing the request.
    if (
        !isset($_POST['csrf_token']) ||
        !is_string($_POST['csrf_token']) ||
        !isset($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        http_response_code(403);
        exit('Invalid CSRF token. Request rejected.');
    }

    $bankName = trim($_POST['bank_name'] ?? '');
    $accountName = trim($_POST['bank_account_name'] ?? '');
    $accountNumber = trim($_POST['bank_account_number'] ?? '');

    $existing = $db->prepare('SELECT id FROM merchant_details WHERE user_id = ?');
    $existing->execute([$__user['id']]);
    $row = $existing->fetch();

    if ($row) {
        $stmt = $db->prepare('UPDATE merchant_details SET bank_name = ?, bank_account_name = ?, bank_account_number = ?, updated_at = CURRENT_TIMESTAMP WHERE user_id = ?');
        $stmt->execute([$bankName, $accountName, $accountNumber, $__user['id']]);
    } else {
        $stmt = $db->prepare('INSERT INTO merchant_details (user_id, bank_name, bank_account_name, bank_account_number) VALUES (?, ?, ?, ?)');
        $stmt->execute([$__user['id'], $bankName, $accountName, $accountNumber]);
    }
    $message = 'Bank account details updated.';
}

$detailsStmt = $db->prepare('SELECT * FROM merchant_details WHERE user_id = ?');
$detailsStmt->execute([$__user['id']]);
$details = $detailsStmt->fetch();

require __DIR__ . '/../includes/header.php';
?>

<h1>Bank Account Settings</h1>
<div class="lab-banner">
  Lab: Flaw 6 – CSRF. This form submits to an authenticated POST endpoint with no CSRF
  token and no Origin/Referer validation, relying only on the session cookie.
</div>

<?php if ($message): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>

<div class="form-card">
  <form method="post" action="/merchant_settings.php">
    <input type="hidden" name="csrf_token"
       value="<?= h($_SESSION['csrf_token']) ?>">
    <div class="form-group">
      <label for="bank_name">Bank name</label>
      <input type="text" id="bank_name" name="bank_name" value="<?= h($details['bank_name'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label for="bank_account_name">Account holder name</label>
      <input type="text" id="bank_account_name" name="bank_account_name" value="<?= h($details['bank_account_name'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label for="bank_account_number">Account number</label>
      <input type="text" id="bank_account_number" name="bank_account_number" value="<?= h($details['bank_account_number'] ?? '') ?>">
    </div>
    <button type="submit" class="btn">Save Bank Details</button>
  </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
