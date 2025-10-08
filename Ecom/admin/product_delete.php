<?php
require_once __DIR__ . '/_header.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) { 
    set_flash('danger', 'Invalid request.'); 
    header('Location: ' . BASE_URL . '/admin/products.php'); 
    exit; 
}

$pdo = get_pdo();
$id = (int)($_POST['id'] ?? 0);

if ($id) {
    try {
        // Check if the product exists
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        
        if (!$product) {
            set_flash('danger', 'Product not found.');
            header('Location: ' . BASE_URL . '/admin/products.php');
            exit;
        }

        // Check if there are any order items for this product
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM order_items WHERE product_id = ?');
        $stmt->execute([$id]);
        $orderItemsCount = $stmt->fetchColumn();

        if ($orderItemsCount > 0) {
            // If there are order items, we'll update the product name to mark it as deleted
            $newName = '[DELETED] ' . $product['name'];
            $stmt = $pdo->prepare('UPDATE products SET name = ?, stock = 0 WHERE id = ?');
            $stmt->execute([$newName, $id]);
            set_flash('warning', 'Product has been marked as deleted but kept in the system because it has existing orders.');
        } else {
            // No order items, safe to delete
            $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
            $stmt->execute([$id]);
            set_flash('success', 'Product deleted successfully.');
        }
    } catch (PDOException $e) {
        error_log('Product deletion error: ' . $e->getMessage());
        set_flash('danger', 'Cannot delete this product because it is referenced in existing orders.');
    }
}

header('Location: ' . BASE_URL . '/admin/products.php');
exit;
