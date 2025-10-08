<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/functions.php';
require_admin();

$pdo = get_pdo();
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="inventory_' . date('Y-m-d') . '.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['Product ID','Name','Category','Price','Stock']);
$stmt = $pdo->query('SELECT id, name, category, price, stock FROM products ORDER BY name ASC');
foreach ($stmt->fetchAll() as $row) {
    fputcsv($out, [
        $row['id'],
        $row['name'],
        $row['category'],
        number_format((float)$row['price'], 2),
        (int)$row['stock']
    ]);
}
fclose($out);
exit;
