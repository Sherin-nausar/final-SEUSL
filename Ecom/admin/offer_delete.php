<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('danger', 'Invalid request.');
    header('Location: ' . BASE_URL . '/admin/offers.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    set_flash('danger', 'Invalid offer.');
    header('Location: ' . BASE_URL . '/admin/offers.php');
    exit;
}

$pdo = get_pdo();
$stmt = $pdo->prepare('DELETE FROM offers WHERE id = ?');
$stmt->execute([$id]);
set_flash('success', 'Offer deleted.');
header('Location: ' . BASE_URL . '/admin/offers.php');
exit;
