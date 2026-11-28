<?php
/**
 * =====================================================================
 *  INTENTIONALLY VULNERABLE — Flaw 4: Insecure CORS Configuration
 * =====================================================================
 * This endpoint returns dummy merchant sales data for the CURRENTLY
 * AUTHENTICATED merchant (identified via the PHP session cookie).
 *
 * It intentionally reflects WHATEVER Origin header the browser sends
 * back in Access-Control-Allow-Origin, and sets
 * Access-Control-Allow-Credentials: true. This combination lets ANY
 * external website that a logged-in merchant happens to visit make a
 * credentialed fetch() to this endpoint and read the authenticated
 * JSON response — a classic insecure CORS misconfiguration.
 *
 * (Reflecting the Origin + credentials:true is used here instead of the
 * invalid `Access-Control-Allow-Origin: *` + credentials combination,
 * which browsers reject outright — this mirrors a very common
 * real-world CORS bug.)
 *
 * DO NOT "fix" this as part of ordinary maintenance — it is the
 * assigned vulnerability for this lab. See README.md Flaw 4 for the
 * approved secure fix (documentation only) and public/demos/cors_poc.html
 * for the harmless cross-origin demonstration page.
 * =====================================================================
 */

require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';

// ---- SECURE CORS CONFIGURATION START ----
// Explicit list of trusted frontend origins
$allowedOrigins = [
    'https://literate-invention-vpr4qwv7qvxq245r-8081.app.github.dev'
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

// Check whether the request origin is trusted
$originAllowed = in_array($origin, $allowedOrigins, true);

// Reject requests from untrusted origins
if ($origin !== '' && !$originAllowed) {
    http_response_code(403);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'error' => 'Origin not allowed.'
    ]);
    exit;
}

// Send CORS headers only to trusted origins
if ($originAllowed) {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Access-Control-Allow-Credentials: true');
    header('Vary: Origin');
}

header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Allow GET requests only
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET, OPTIONS');
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'error' => 'Method not allowed.'
    ]);
    exit;
}

// ---- SECURE CORS CONFIGURATION END ----

header('Content-Type: application/json');

$user = current_user();
if (!$user || $user['role'] !== 'merchant') {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Not authenticated as merchant.']);
    exit;
}

$db = get_db();
$orders = $db->prepare('SELECT orders.id, orders.total, orders.created_at, users.username, users.email
                         FROM orders JOIN users ON users.id = orders.user_id
                         ORDER BY orders.created_at DESC');
$orders->execute();

$bankStmt = $db->prepare('SELECT bank_name, bank_account_name, bank_account_number FROM merchant_details WHERE user_id = ?');
$bankStmt->execute([$user['id']]);

echo json_encode([
    'success' => true,
    'merchant' => $user['username'],
    'orders' => $orders->fetchAll(),
    'bank_details_on_file' => $bankStmt->fetch(), // included to make the impact of leaking this response clear in the lab
]);
