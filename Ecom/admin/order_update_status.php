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
$status = strtolower(trim($_POST['status'] ?? ''));
$allowed = ['pending','paid','processing','shipped','delivered','cancelled'];
if ($id <= 0 || !in_array($status, $allowed, true)) {
    set_flash('danger', 'Invalid input.');
    header('Location: ' . BASE_URL . '/admin/orders.php');
    exit;
}

$pdo = get_pdo();
try {
    $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
    $stmt->execute([$status, $id]);
    set_flash('success', 'Order status updated to ' . ucfirst($status) . '.');
} catch (Throwable $e) {
    set_flash('danger', 'Failed to update status.');
}

header('Location: ' . BASE_URL . '/admin/order_view.php?id=' . $id);
exit;
