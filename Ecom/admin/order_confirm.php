<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('danger', 'Invalid request.');
    header('Location: ' . BASE_URL . '/admin/orders.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    set_flash('danger', 'Invalid order.');
    header('Location: ' . BASE_URL . '/admin/orders.php');
    exit;
}

try {
    confirm_order($id);
    set_flash('success', 'Order confirmed.');
} catch (Throwable $e) {
    set_flash('danger', 'Failed to confirm order: ' . $e->getMessage());
}

header('Location: ' . BASE_URL . '/admin/order_view.php?id=' . $id);
exit;
