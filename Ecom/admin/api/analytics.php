<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../inc/functions.php';
require_admin();
header('Content-Type: application/json');

$pdo = get_pdo();
$type = $_GET['type'] ?? '';
$from = $_GET['from'] ?? null;
$to = $_GET['to'] ?? null;

function json_out($labels, $values) {
  echo json_encode(['labels' => array_values($labels), 'values' => array_values($values)]);
  exit;
}

if ($type === 'revenues_30') {
  $labels = [];$values=[];
  for ($i=29; $i>=0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $labels[] = $d;
    $values[$d] = 0.0;
  }
  $stmt = $pdo->prepare("SELECT DATE(created_at) d, SUM(total_amount) t FROM orders WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY d");
  $stmt->execute();
  foreach ($stmt->fetchAll() as $row) {
    $d = $row['d'];
    if (isset($values[$d])) $values[$d] = (float)$row['t'];
  }
  json_out($labels, $values);
}

if ($type === 'revenue_range') {
  $from = $from ?: date('Y-m-01');
  $to = $to ?: date('Y-m-d');
  $labels = [];$values=[];
  $cur = strtotime($from);
  $end = strtotime($to);
  while ($cur <= $end) {
    $d = date('Y-m-d', $cur);
    $labels[] = $d; $values[$d] = 0.0;
    $cur = strtotime('+1 day', $cur);
  }
  $stmt = $pdo->prepare("SELECT DATE(created_at) d, SUM(total_amount) t FROM orders WHERE DATE(created_at) BETWEEN ? AND ? GROUP BY d");
  $stmt->execute([$from, $to]);
  foreach ($stmt->fetchAll() as $row) {
    $d = $row['d'];
    if (isset($values[$d])) $values[$d] = (float)$row['t'];
  }
  json_out($labels, $values);
}

if ($type === 'product_performance') {
  $from = $from ?: date('Y-m-01');
  $to = $to ?: date('Y-m-d');
  $stmt = $pdo->prepare("SELECT p.name, SUM(oi.quantity) qty FROM order_items oi JOIN orders o ON o.id=oi.order_id JOIN products p ON p.id=oi.product_id WHERE DATE(o.created_at) BETWEEN ? AND ? GROUP BY oi.product_id ORDER BY qty DESC LIMIT 10");
  $stmt->execute([$from, $to]);
  $labels = [];$values=[];
  foreach ($stmt->fetchAll() as $row) { $labels[] = $row['name']; $values[] = (int)$row['qty']; }
  echo json_encode(['labels'=>$labels, 'values'=>$values]);
  exit;
}

// New: orders count for last 30 days
if ($type === 'orders_30') {
  $labels = [];$values=[];
  for ($i=29; $i>=0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $labels[] = $d; $values[$d] = 0;
  }
  $stmt = $pdo->prepare("SELECT DATE(created_at) d, COUNT(*) c FROM orders WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY d");
  $stmt->execute();
  foreach ($stmt->fetchAll() as $row) {
    $d = $row['d'];
    if (isset($values[$d])) $values[$d] = (int)$row['c'];
  }
  json_out($labels, $values);
}

echo json_encode(['error' => 'Unknown type']);
