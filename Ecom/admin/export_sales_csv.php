<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/functions.php';
require_admin();

$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');
$pdo = get_pdo();

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="sales_' . $from . '_to_' . $to . '.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['Order ID','Date','Customer','Email','Payment','Status','Total']);

$stmt = $pdo->prepare('SELECT id, created_at, customer_name, email, payment_method, status, total_amount FROM orders WHERE DATE(created_at) BETWEEN ? AND ? ORDER BY created_at ASC');
$stmt->execute([$from, $to]);
foreach ($stmt->fetchAll() as $row) {
    fputcsv($out, [
        $row['id'],
        $row['created_at'],
        $row['customer_name'],
        $row['email'],
        strtoupper($row['payment_method']),
        ucfirst($row['status']),
        number_format((float)$row['total_amount'], 2)
    ]);
}
fclose($out);
exit;
