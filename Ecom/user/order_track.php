<?php
require_once __DIR__ . '/../components/header.php';
require_user();
$pdo = get_pdo();
$uid = (int)$_SESSION['user_id'];
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ? LIMIT 1');
$stmt->execute([$id, $uid]);
$o = $stmt->fetch();
if (!$o) { set_flash('warning', 'Order not found.'); header('Location: ' . BASE_URL . '/user/orders.php'); exit; }

$status = strtolower($o['status']);
$steps = ['pending','processing','shipped','delivered'];
// paid is equivalent to processing for the tracker
if ($status === 'paid') { $status = 'processing'; }
$currentIndex = array_search($status, $steps, true);
if ($currentIndex === false) { $currentIndex = 0; }
?>
<h3 class="mb-2">Track Order #<?php echo (int)$o['id']; ?></h3>
<div class="text-muted mb-3">Placed on <?php echo h($o['created_at']); ?> • Total ₹<?php echo number_format((float)$o['total_amount'],2); ?> • Payment: <?php echo h(strtoupper($o['payment_method'])); ?></div>
<div class="tracker">
  <?php foreach ($steps as $i => $s): $cls = $i < $currentIndex ? 'done' : ($i === $currentIndex ? 'active' : ''); ?>
    <div class="step <?php echo $cls; ?>">
      <?php if ($i < count($steps)-1): ?><div class="line"></div><?php endif; ?>
      <div class="dot"></div>
      <div class="label"><?php echo ucfirst($s); ?></div>
    </div>
  <?php endforeach; ?>
</div>
<div class="row g-3">
  <div class="col-lg-7">
    <div class="p-3 bg-white border rounded">
      <h6>Shipping Address</h6>
      <div><?php echo nl2br(h($o['address'])); ?></div>
      <div class="text-muted small"><?php echo h($o['city'] . ', ' . $o['state'] . ' ' . $o['zip']); ?></div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="p-3 bg-white border rounded">
      <h6>Actions</h6>
      <a class="btn btn-outline-secondary" target="_blank" href="<?php echo BASE_URL; ?>/invoice.php?id=<?php echo (int)$o['id']; ?>">View Invoice</a>
      <a class="btn btn-outline-primary" href="<?php echo BASE_URL; ?>/user/orders.php">Back to Orders</a>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../components/footer.php'; ?>
