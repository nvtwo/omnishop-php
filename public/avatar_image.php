<?php
/**
 * SECURE AVATAR IMAGE HANDLER — Flaw 3
 *
 * Serves validated avatar images from storage outside
 * the public web directory.
 */

$filename = $_GET['file'] ?? '';

// Accept only randomly generated filenames:
// 32 hexadecimal characters followed by .jpg or .png
if (!is_string($filename) ||
    !preg_match('/\A[a-f0-9]{32}\.(jpg|png)\z/D', $filename)) {
    http_response_code(404);
    exit('Image not found.');
}

$storageDir = dirname(__DIR__) . '/storage/avatars';
$filePath = $storageDir . '/' . $filename;

// Ensure file exists and is readable
if (!is_file($filePath) || !is_readable($filePath)) {
    http_response_code(404);
    exit('Image not found.');
}

// Detect actual MIME type
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($filePath);

$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png'
];

$extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

if (!isset($allowedTypes[$mimeType]) ||
    $allowedTypes[$mimeType] !== $extension) {
    http_response_code(404);
    exit('Image not found.');
}

// Send image content to the browser
header('Content-Type: ' . $mimeType);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=3600');
header('Content-Length: ' . filesize($filePath));

readfile($filePath);
exit;
