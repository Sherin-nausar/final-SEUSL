<?php
require_once __DIR__ . '/_header.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) { set_flash('danger', 'Invalid request.'); header('Location: ' . BASE_URL . '/admin/categories.php'); exit; }
$pdo = get_pdo();
$id = (int)($_POST['id'] ?? 0);
if ($id) {
  try {
    $s = $pdo->prepare('DELETE FROM categories WHERE id = ?');
    $s->execute([$id]);
    set_flash('success', 'Category deleted.');
  } catch (Throwable $e) {
    set_flash('danger', 'Failed to delete category.');
  }
}
header('Location: ' . BASE_URL . '/admin/categories.php');
exit;
