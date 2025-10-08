<?php
require_once __DIR__ . '/../components/header.php';
require_user();
$pdo = get_pdo();
$uid = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$uid]);
$rows = $stmt->fetchAll();
?>
<h3 class="mb-3">My Orders</h3>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>#</th><th>Date</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): $status=strtolower($r['status']); ?>
        <tr>
          <td>#<?php echo (int)$r['id']; ?></td>
          <td><?php echo h($r['created_at']); ?></td>
          <td>₹<?php echo number_format((float)$r['total_amount'],2); ?></td>
          <td><?php echo h(strtoupper($r['payment_method'])); ?></td>
          <td>
            <?php
              $badge='secondary';
              if ($status==='paid') $badge='success';
              if ($status==='pending') $badge='warning text-dark';
              if ($status==='processing') $badge='info';
              if ($status==='shipped') $badge='primary';
              if ($status==='delivered') $badge='success';
              if ($status==='cancelled') $badge='danger';
            ?>
            <span class="badge bg-<?php echo $badge; ?>"><?php echo ucfirst($status); ?></span>
          </td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL; ?>/user/order_track.php?id=<?php echo (int)$r['id']; ?>">Track</a>
            <a class="btn btn-sm btn-outline-secondary" href="<?php echo BASE_URL; ?>/invoice.php?id=<?php echo (int)$r['id']; ?>" target="_blank">Invoice</a>
          </td>
        </tr>
      <?php endforeach; if (!$rows): ?>
        <tr><td colspan="6" class="text-center text-muted">No orders yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/../components/footer.php'; ?>
