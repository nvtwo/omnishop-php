<?php
/**
 * =====================================================================
 * SECURE VERSION — Flaw 5: SQL Injection in ORDER BY Clause
 * =====================================================================
 * GET /api/catalog_filter.php?category=...&search=...&sort=...
 *
 * Category and search use parameterized queries.
 * Sort values are validated against a strict allowlist.
 * User input is never directly concatenated into ORDER BY.
 * =====================================================================
 */

require_once __DIR__ . '/../../includes/db.php';

header('Content-Type: application/json');

$db = get_db();

$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'name';

// ---- SECURE SORT HANDLING START ----

// Only these predefined sorting options are permitted.
$allowedSort = [
    'price_asc'  => 'price ASC',
    'price_desc' => 'price DESC',
    'name'       => 'name ASC'
];

// Reject any sorting value that is not in the allowlist.
if (!is_string($sort) || !array_key_exists($sort, $allowedSort)) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'error' => 'Invalid sorting parameter.'
    ]);

    exit;
}

// Use the corresponding predefined SQL expression.
$orderBy = $allowedSort[$sort];

// ---- SECURE SORT HANDLING END ----

$where = [];
$params = [];

// Category filtering
if ($category !== '' && $category !== 'all') {
    $where[] = 'category = ?';
    $params[] = $category;
}

// Product name searching
if ($search !== '') {
    $where[] = 'name LIKE ?';
    $params[] = '%' . $search . '%';
}

// Construct SQL query
$sql = 'SELECT id, name, description, price, category, image
        FROM products';

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

// Append only the predefined ORDER BY expression.
$sql .= ' ORDER BY ' . $orderBy;

try {
    $stmt = $db->prepare($sql);
    $stmt->execute($params);

    $products = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'count' => count($products),
        'products' => $products
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'error' => 'Unable to retrieve products.'
    ]);
}
