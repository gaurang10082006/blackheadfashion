<?php
session_start();
require_once '../includes/config.php';

// Check if user is logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect all POST variables
    $store_name = clean($_POST['store_name'] ?? '');
    $support_email = clean($_POST['support_email'] ?? '');
    $contact_phone = clean($_POST['contact_phone'] ?? '');
    $instagram = clean($_POST['instagram'] ?? '');
    $facebook = clean($_POST['facebook'] ?? '');
    
    try {
        $pdo->beginTransaction();

        $settings_to_update = [
            'store_name' => $store_name,
            'support_email' => $support_email,
            'contact_phone' => $contact_phone,
            'instagram' => $instagram,
            'facebook' => $facebook
        ];

        $stmt = $pdo->prepare("INSERT INTO settings (key_name, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value = ?");
        
        foreach ($settings_to_update as $key => $value) {
            $stmt->execute([$key, $value, $value]);
        }

        $pdo->commit();
        $_SESSION['success'] = "Store settings updated successfully.";
    } catch (PDOException $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Error updating settings: " . $e->getMessage();
    }

    header("Location: index.php?page=settings");
    exit;
} else {
    header("Location: index.php?page=settings");
    exit;
}
?>
