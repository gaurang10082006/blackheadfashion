<?php
require_once '../includes/config.php';

$password = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT IGNORE INTO admins (name, email, password) VALUES (?, ?, ?)");
$stmt->execute(['Admin User', 'admin@blackhead.com', $password]);

echo "Admin user seeded successfully.\n";

// Sample Products
$products = [
    [
        'name' => 'Classic Black Hoodie',
        'slug' => 'classic-black-hoodie',
        'description' => 'Premium heavyweight cotton hoodie in matte black.',
        'price' => 2499,
        'category_id' => 1,
        'sku' => 'BH-HOD-001',
        'is_featured' => 1,
        'is_new' => 1
    ],
    [
        'name' => 'Slim Fit Denim',
        'slug' => 'slim-fit-denim',
        'description' => 'Tapered fit indigo denim with stretch comfort.',
        'price' => 3299,
        'category_id' => 1,
        'sku' => 'BH-DNM-002',
        'is_featured' => 1,
        'is_new' => 0
    ],
    [
        'name' => 'Floral Summer Dress',
        'slug' => 'floral-summer-dress',
        'description' => 'Lightweight breathable dress for the perfect summer vibe.',
        'price' => 1899,
        'category_id' => 2,
        'sku' => 'BH-DRS-003',
        'is_featured' => 1,
        'is_new' => 1
    ]
];

foreach ($products as $p) {
    $stmt = $pdo->prepare("INSERT IGNORE INTO products (name, slug, description, price, category_id, sku, is_featured, is_new) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$p['name'], $p['slug'], $p['description'], $p['price'], $p['category_id'], $p['sku'], $p['is_featured'], $p['is_new']]);
}

echo "Sample products seeded successfully.\n";
?>
