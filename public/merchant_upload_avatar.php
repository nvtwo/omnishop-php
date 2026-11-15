<?php
/**
 * =====================================================================
 *  INTENTIONALLY VULNERABLE — Flaw 3: Unrestricted File Upload
 * =====================================================================
 * The FRONTEND (see js/avatar_upload.js) only checks the file extension
 * against an allow-list (.png/.jpg/.jpeg) as a client-side convenience
 * check — this is trivial to bypass since the client fully controls
 * the request.
 *
 * The BACKEND below intentionally:
 *   - does NOT re-validate the file extension,
 *   - does NOT check the file's magic bytes / MIME type,
 *   - does NOT rename the uploaded file,
 *   - stores the file in a PUBLIC, web-accessible directory that Apache
 *     will execute PHP in (see docker/ apache config).
 *
 * This allows an attacker to upload a '.php' file disguised as an
 * avatar and then execute it directly by visiting its public URL.
 *
 * DO NOT "fix" this as part of ordinary maintenance — it is the
 * assigned vulnerability for this lab. See README.md Flaw 3 for the
 * approved secure fix (documentation only) and public/demos/shell_poc.php
 * for the harmless proof-of-concept payload used in the demonstration.
 * =====================================================================
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$__user = require_role('merchant');
$pageTitle = 'Upload Avatar';

$message = null;
$messageType = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $file = $_FILES['avatar'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = 'Upload failed (error code ' . $file['error'] . ').';
        $messageType = 'error';
    } else {
        // ---- VULNERABLE UPLOAD HANDLING START ----
        // INTENTIONALLY MISSING: server-side extension allow-list check.
        // INTENTIONALLY MISSING: magic-number / MIME-type validation
        //   (e.g. finfo_file(), getimagesize()).
        // INTENTIONALLY PRESERVES the original filename instead of
        //   generating a random/safe name.
        $originalName = basename($file['name']);
        $destination = UPLOAD_DIR . '/' . $originalName;

        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $publicUrl = UPLOAD_URL_BASE . '/' . rawurlencode($originalName);

            $stmt = get_db()->prepare('UPDATE users SET avatar_path = ? WHERE id = ?');
            $stmt->execute([$publicUrl, $__user['id']]);
            $__user['avatar_path'] = $publicUrl;

            $message = 'Avatar uploaded successfully. Public URL: ' . $publicUrl;
            $messageType = 'success';
        } else {
            $message = 'Failed to move uploaded file.';
            $messageType = 'error';
        }
        // ---- VULNERABLE UPLOAD HANDLING END ----
    }
}

require __DIR__ . '/../includes/header.php';
?>

<h1>Merchant Avatar Upload</h1>
<div class="lab-banner">
  Lab: Flaw 3 – Unrestricted File Upload. Client-side validation only checks the extension;
  the server intentionally skips server-side content validation and stores files publicly
  with their original filename.
</div>

<?php if ($message): ?>
  <div class="alert alert-<?= $messageType === 'error' ? 'error' : ($messageType === 'success' ? 'success' : 'info') ?>">
    <?= h($message) ?>
    <?php if ($messageType === 'success'): ?>
      <br><a href="<?= h($__user['avatar_path']) ?>" target="_blank" rel="noopener">Open uploaded file</a>
    <?php endif; ?>
  </div>
<?php endif; ?>

<div class="form-card">
  <?php if ($__user['avatar_path']): ?>
    <p>Current avatar:</p>
    <img class="avatar-preview" src="<?= h($__user['avatar_path']) ?>" alt="Current avatar">
  <?php endif; ?>

  <form method="post" action="/merchant_upload_avatar.php" enctype="multipart/form-data" id="avatarForm" style="margin-top:16px;">
    <div class="form-group">
      <label for="avatar">Choose an image (PNG/JPG/JPEG)</label>
      <input type="file" id="avatar" name="avatar" accept=".png,.jpg,.jpeg,image/png,image/jpeg" required>
      <p class="help-text" id="clientValidationMsg"></p>
    </div>
    <button type="submit" class="btn">Upload Avatar</button>
  </form>
</div>

<script src="/js/avatar_upload.js"></script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
