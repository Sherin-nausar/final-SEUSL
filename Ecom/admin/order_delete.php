<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/functions.php';
require_once __DIR__ . '/_header.php';

// Check if user is logged in and is admin
if (!admin_logged_in()) {
    header('Location: ' . BASE_URL . '/user/login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);

if ($id) {
    try {
        $pdo = get_pdo();
        
        // Begin transaction
        $pdo->beginTransaction();
        
        // First delete order items to maintain referential integrity
        $stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id = ?");
        $stmt->execute([$id]);
        
        // Then delete the order
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        
        // Commit the transaction
        $pdo->commit();
        
        $_SESSION['success'] = 'Order deleted successfully';
    } catch (PDOException $e) {
        // Rollback the transaction on error
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $_SESSION['error'] = 'Error deleting order: ' . $e->getMessage();
    }
} else {
    $_SESSION['error'] = 'Invalid order ID';
}

// Redirect back to orders page
header('Location: ' . BASE_URL . '/admin/orders.php');
exit;
