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

    $maxSize = 2 * 1024 * 1024; // 2 MB

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png'
    ];

    try {
        // 1. Check upload error
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('File upload failed.');
        }

        // 2. Check file size
        if ($file['size'] <= 0 || $file['size'] > $maxSize) {
            throw new RuntimeException(
                'File must be smaller than 2 MB.'
            );
        }

        // 3. Check original extension
        $extension = strtolower(
            pathinfo($file['name'], PATHINFO_EXTENSION)
        );

        if (!in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
            throw new RuntimeException(
                'Only JPG, JPEG and PNG files are allowed.'
            );
        }

        // 4. Verify this is a real uploaded file
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Invalid uploaded file.');
        }

        // 5. Detect actual MIME type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!isset($allowedTypes[$mimeType])) {
            throw new RuntimeException(
                'Invalid image format.'
            );
        }

        // 6. Verify image structure
        $imageInfo = @getimagesize($file['tmp_name']);

        if ($imageInfo === false ||
            $imageInfo['mime'] !== $mimeType) {
            throw new RuntimeException(
                'File is not a valid image.'
            );
        }

        // 7. Generate unpredictable filename
        $safeFilename = bin2hex(random_bytes(16))
            . '.' . $allowedTypes[$mimeType];

        // 8. Store outside public directory
        $storageDir = dirname(__DIR__) . '/storage/avatars';

        if (!is_dir($storageDir) &&
            !mkdir($storageDir, 0750, true) &&
            !is_dir($storageDir)) {
            throw new RuntimeException(
                'Unable to create avatar storage.'
            );
        }

        $destination = $storageDir . '/' . $safeFilename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException(
                'Unable to save uploaded image.'
            );
        }

        // 9. Store controlled image URL in database
        $publicUrl = '/avatar_image.php?file='
            . rawurlencode($safeFilename);

        $stmt = get_db()->prepare(
            'UPDATE users SET avatar_path = ? WHERE id = ?'
        );

        try {
            $stmt->execute([$publicUrl, $__user['id']]);
        } catch (Throwable $e) {
            @unlink($destination);
            throw $e;
        }

        $__user['avatar_path'] = $publicUrl;

        $message = 'Avatar uploaded successfully.';
        $messageType = 'success';

    } catch (RuntimeException $e) {
        $message = $e->getMessage();
        $messageType = 'error';
    }
}

require __DIR__ . '/../includes/header.php';
?>

<h1>Merchant Avatar Upload</h1>
<div class="lab-banner">
  Lab: Flaw 3 – Secured File Upload.
  Uploaded avatars are validated on the server and stored
  outside the public web directory.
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
