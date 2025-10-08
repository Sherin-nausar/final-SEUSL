<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    set_flash('danger', 'Invalid request.');
    header('Location: ' . BASE_URL . '/admin/users.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$active = ($_POST['active'] ?? '') === '1' ? 1 : 0;
if ($id <= 0) {
    set_flash('danger', 'Invalid user.');
    header('Location: ' . BASE_URL . '/admin/users.php');
    exit;
}

$pdo = get_pdo();
$stmt = $pdo->prepare('UPDATE users SET is_active = ? WHERE id = ?');
$stmt->execute([$active, $id]);
set_flash('success', 'User ' . ($active ? 'activated' : 'deactivated') . '.');
header('Location: ' . BASE_URL . '/admin/users.php');
exit;
