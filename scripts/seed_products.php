<?php
// Simple seed script to replace products with sample firearm items.
// Usage: open in browser: http://localhost/Paul/ecommerce/scripts/seed_products.php?secret=seed123

require_once __DIR__ . '/../config/db.php';

$secret = 'seed123';
if (!isset($_GET['secret']) || $_GET['secret'] !== $secret) {
    echo "Provide ?secret=seed123 to run the seed script.";
    exit;
}

// Make sure table exists
$check = $conn->query("SHOW TABLES LIKE 'products'");
if (!$check || $check->num_rows === 0) {
    echo "Table `products` not found. Please import the database schema first.";
    exit;
}

// Replace products
$conn->query("SET FOREIGN_KEY_CHECKS=0");
$conn->query("TRUNCATE TABLE products");
$conn->query("SET FOREIGN_KEY_CHECKS=1");

$items = [
    [
        'name' => 'Maverick Compact 9mm',
        'description' => 'Reliable 9mm compact pistol with modern ergonomic grip. Ideal for self-defense and duty use.',
        'price' => 499.99,
        'stock' => 12,
        'image' => 'gun1.svg'
    ],
    [
        'name' => 'Ranger Tactical Carbine',
        'description' => 'Lightweight carbine with accessory rail and adjustable stock for precision and modularity.',
        'price' => 899.00,
        'stock' => 8,
        'image' => 'gun2.svg'
    ],
    [
        'name' => 'Sentinel Precision Rifle',
        'description' => 'Bolt-action precision rifle chambered for long-range accuracy. Match-grade barrel and trigger.',
        'price' => 1299.50,
        'stock' => 4,
        'image' => 'gun3.svg'
    ]
];

$stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, image, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
foreach ($items as $it) {
    $stmt->bind_param('ssdis', $it['name'], $it['description'], $it['price'], $it['stock'], $it['image']);
    $stmt->execute();
    echo "Inserted: " . htmlspecialchars($it['name']) . "<br>";
}

echo "\nSeed complete. Visit public/index.php to view products.";
