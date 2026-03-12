<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_id'])) {
    exit('Unauthorized');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == 'add') {
        $name = clean($_POST['name']);
        $slug = strtolower(str_replace(' ', '-', $name)) . '-' . rand(100, 999);
        $description = $_POST['description'];
        $price = (float)$_POST['price'];
        $discountPrice = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : null;
        $categoryId = (int)$_POST['category_id'];
        $brand = clean($_POST['brand']);
        $sku = clean($_POST['sku']);

        try {
            $pdo->beginTransaction();

            // Insert Product
            $stmt = $pdo->prepare("INSERT INTO products (name, slug, description, price, discount_price, category_id, brand, sku, status) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')");
            $stmt->execute([$name, $slug, $description, $price, $discountPrice, $categoryId, $brand, $sku]);
            $productId = $pdo->lastInsertId();

            // Handle Variants
            if (isset($_POST['variants'])) {
                foreach ($_POST['variants'] as $v) {
                    if (!empty($v['size']) || !empty($v['color'])) {
                        $stmt = $pdo->prepare("INSERT INTO product_variants (product_id, size, color, sku, stock) VALUES (?, ?, ?, ?, ?)");
                        $stmt->execute([$productId, clean($v['size']), clean($v['color']), clean($v['sku']), (int)$v['stock']]);
                    }
                }
            }

            // Handle Images (Simplified for now - just saving filenames if any)
            if (!empty($_FILES['images']['name'][0])) {
                foreach ($_FILES['images']['name'] as $key => $imageName) {
                    $tmpName = $_FILES['images']['tmp_name'][$key];
                    $ext = pathinfo($imageName, PATHINFO_EXTENSION);
                    $newName = uniqid() . '.' . $ext;
                    $target = '../assets/images/' . $newName;

                    if (move_uploaded_file($tmpName, $target)) {
                        $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image, is_main) VALUES (?, ?, ?)");
                        $status = ($key == 0) ? 1 : 0;
                        $stmt->execute([$productId, $newName, $status]);
                    }
                }
            }

            $pdo->commit();
            $_SESSION['success'] = "Product added successfully!";
        } catch (Exception $e) {
            $pdo->rollBack();
            $_SESSION['error'] = "Error: " . $e->getMessage();
        }
    }

    if ($action == 'delete') {
        $id = (int)$_POST['id'];
        // Ideally should delete images from disk too
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success'] = "Product deleted!";
    }
}

header("Location: index.php?page=products");
exit;
?>
