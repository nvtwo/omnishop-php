<?php
/**
 * OmniShop database initializer / seeder.
 * Run via: php database/init_db.php
 * Creates database/omnishop.sqlite (if missing), applies schema, and seeds dummy data.
 * Safe to re-run: it drops and recreates all tables.
 */

require_once __DIR__ . '/../config/config.php';

$dbPath = DB_PATH;

// Fresh start every time this script is run.
if (file_exists($dbPath)) {
    unlink($dbPath);
}

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$schema = file_get_contents(__DIR__ . '/schema.sql');
$pdo->exec($schema);

echo "Schema applied.\n";

// ---------- Seed users ----------
function createUser(PDO $pdo, $username, $email, $password, $role, $fullName, $address) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash, role, full_name, address) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$username, $email, $hash, $role, $fullName, $address]);
    return $pdo->lastInsertId();
}

$alice = createUser($pdo, 'alice', 'alice@example.test', 'Password123!', 'customer', 'Alice Tan', '12 Jalan Bunga, Kuala Lumpur, Malaysia');
$bob   = createUser($pdo, 'bob', 'bob@example.test', 'Password123!', 'customer', 'Bob Lim', '88 Lorong Damai, Penang, Malaysia');
$carol = createUser($pdo, 'carol', 'carol@example.test', 'Password123!', 'customer', 'Carol Wong', '5 Jalan Seri, Johor Bahru, Malaysia');

$merchant1 = createUser($pdo, 'merchant1', 'merchant1@example.test', 'MerchantPass123!', 'merchant', 'OmniShop Gadgets Sdn Bhd', 'Unit 3, Tech Park, Cyberjaya, Malaysia');

echo "Users seeded (alice, bob, carol, merchant1).\n";

// ---------- Seed merchant bank details (dummy) ----------
$stmt = $pdo->prepare('INSERT INTO merchant_details (user_id, bank_name, bank_account_name, bank_account_number) VALUES (?, ?, ?, ?)');
$stmt->execute([$merchant1, 'Dummy Test Bank', 'OmniShop Gadgets Sdn Bhd', '1234567890']);

echo "Merchant bank details seeded.\n";

// ---------- Seed products ----------
$products = [
    ['Wireless Mouse', 'A smooth wireless mouse with ergonomic design.', 29.90, 'Electronics', 'wireless_mouse.jpg'],
    ['Mechanical Keyboard', 'RGB backlit mechanical keyboard, blue switches.', 149.90, 'Electronics', 'mechanical_keyboard.jpg'],
    ['USB-C Hub', '7-in-1 USB-C hub with HDMI and card reader.', 59.90, 'Electronics', 'usb_c_hub.jpg'],
    ['Canvas Backpack', 'Durable canvas backpack for daily commute.', 79.00, 'Bags', 'canvas_backpack.jpg'],
    ['Running Shoes', 'Lightweight running shoes with breathable mesh.', 189.00, 'Footwear', 'running_shoes.jpg'],
    ['Ceramic Mug', 'Minimalist 350ml ceramic coffee mug.', 15.50, 'Home', 'ceramic_cup.jpg'],
    ['Desk Lamp', 'LED desk lamp with adjustable brightness.', 45.00, 'Home', 'desk_lamp.jpg'],
    ['Yoga Mat', 'Non-slip yoga mat, 6mm thickness.', 39.90, 'Fitness', 'yoga_mat.jpg'],
    ['Bluetooth Speaker', 'Portable speaker with 12-hour battery life.', 99.90, 'Electronics', 'bluetooth_speaker.jpg'],
    ['Water Bottle', 'Insulated stainless steel water bottle, 750ml.', 25.00, 'Fitness', 'water_bottle.jpg'],
];

$stmt = $pdo->prepare('INSERT INTO products (name, description, price, category, image) VALUES (?, ?, ?, ?, ?)');
foreach ($products as $p) {
    $stmt->execute($p);
}

echo "Products seeded (" . count($products) . " items).\n";

// ---------- Seed orders for different customers (for IDOR demo) ----------
function createOrder(PDO $pdo, $userId, $items, $shippingName, $shippingAddress) {
    $total = 0;
    foreach ($items as $it) {
        $total += $it['price'] * $it['qty'];
    }
    $stmt = $pdo->prepare('INSERT INTO orders (user_id, total, shipping_name, shipping_address, payment_note) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$userId, $total, $shippingName, $shippingAddress, 'Dummy payment: Visa **** **** **** 4242 (test data only)']);
    $orderId = $pdo->lastInsertId();

    $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
    foreach ($items as $it) {
        $itemStmt->execute([$orderId, $it['product_id'], $it['qty'], $it['price']]);
    }
    return $orderId;
}

$orderAlice1 = createOrder($pdo, $alice, [
    ['product_id' => 1, 'qty' => 1, 'price' => 29.90],
    ['product_id' => 3, 'qty' => 2, 'price' => 59.90],
], 'Alice Tan', '12 Jalan Bunga, Kuala Lumpur, Malaysia');

$orderBob1 = createOrder($pdo, $bob, [
    ['product_id' => 2, 'qty' => 1, 'price' => 149.90],
], 'Bob Lim', '88 Lorong Damai, Penang, Malaysia');

$orderCarol1 = createOrder($pdo, $carol, [
    ['product_id' => 5, 'qty' => 1, 'price' => 189.00],
    ['product_id' => 10, 'qty' => 1, 'price' => 25.00],
], 'Carol Wong', '5 Jalan Seri, Johor Bahru, Malaysia');

$orderAlice2 = createOrder($pdo, $alice, [
    ['product_id' => 9, 'qty' => 1, 'price' => 99.90],
], 'Alice Tan', '12 Jalan Bunga, Kuala Lumpur, Malaysia');

echo "Orders seeded. Order IDs: alice=[$orderAlice1,$orderAlice2] bob=[$orderBob1] carol=[$orderCarol1]\n";

echo "\nDatabase initialized successfully at: $dbPath\n";
