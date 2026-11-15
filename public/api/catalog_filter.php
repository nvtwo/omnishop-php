<?php
/**
 * =====================================================================
 *  INTENTIONALLY VULNERABLE ENDPOINT — Flaw 5: SQL Injection in ORDER BY
 * =====================================================================
 * GET /api/catalog_filter.php?category=...&search=...&sort=...
 *
 * The `category` and `search` inputs ARE parameterized (safe).
 * The `sort` input is INTENTIONALLY concatenated directly into the SQL
 * ORDER BY clause with no parameterization and no allow-list validation.
 * This mirrors a common real-world mistake: developers assume sort
 * parameters are "just UI options" and skip input validation, because
 * placeholders cannot be used for identifiers/expressions in ORDER BY.
 *
 * DO NOT "fix" this file as part of ordinary maintenance — it is the
 * assigned vulnerability for this lab. See README.md Flaw 5 for the
 * approved secure fix (documentation only).
 * =====================================================================
 */

require_once __DIR__ . '/../../includes/db.php';

header('Content-Type: application/json');

$db = get_db();

$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'name'; // e.g. "price_asc", "price_desc", "name"
                                 // VULNERABLE: also accepts raw SQL expressions, see demos/sqli_demo.html

$where = [];
$params = [];

if ($category !== '' && $category !== 'all') {
    $where[] = 'category = ?';
    $params[] = $category;
}
if ($search !== '') {
    $where[] = 'name LIKE ?';
    $params[] = '%' . $search . '%';
}

$sql = 'SELECT id, name, description, price, category, image FROM products';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

// ---- VULNERABLE SORT HANDLING START ----
// A short allow-list exists for the normal UI dropdown values, but anything
// that does not match falls through and is concatenated directly into the
// query, unsanitized. This is the intentional SQL injection point.
switch ($sort) {
    case 'price_asc':
        $orderBy = 'price ASC';
        break;
    case 'price_desc':
        $orderBy = 'price DESC';
        break;
    case 'name':
        $orderBy = 'name ASC';
        break;
    default:
        // INTENTIONALLY VULNERABLE: raw user input concatenated into SQL.
        $orderBy = $sort;
        break;
}

$sql .= ' ORDER BY ' . $orderBy;
// ---- VULNERABLE SORT HANDLING END ----

try {
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();
    echo json_encode([
        'success' => true,
        'sql_debug' => $sql, // exposed intentionally for lab visibility into the injected query
        'count' => count($products),
        'products' => $products,
    ]);
} catch (PDOException $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'sql_debug' => $sql,
        'error' => $e->getMessage(),
    ]);
}
