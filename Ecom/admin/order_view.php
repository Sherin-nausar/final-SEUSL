<?php
require_once __DIR__ . '/_header.php';
$id = (int)($_GET['id'] ?? 0);
$order = $id ? get_order($id) : null;
if (!$order) { set_flash('warning', 'Order not found.'); header('Location: ' . BASE_URL . '/admin/orders.php'); exit; }
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0">Order #<?php echo (int)$order['id']; ?></h4>
  <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>/admin/orders.php">Back</a>
</div>
<div class="row g-3">
  <div class="col-lg-6">
    <div class="p-3 bg-white border rounded">
      <h6>Customer</h6>
      <div><strong><?php echo h($order['customer_name']); ?></strong></div>
      <div class="text-muted small">Placed: <?php echo h($order['created_at']); ?></div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="p-3 bg-white border rounded">
      <h6>Payment & Shipping</h6>
      <div class="mb-1"><strong>Payment:</strong>
        <?php if (strtolower($order['payment_method'])==='card'): ?>
          <span class="badge bg-success">CARD</span>
        <?php else: ?>
          <span class="badge bg-warning text-dark">CASH ON DELIVERY</span>
        <?php endif; ?>
      </div>
      <div class="mb-2"><strong>Status:</strong>
        <?php
          $status = strtolower($order['status']);
          $statusBadge = 'secondary';
          if ($status==='paid') $statusBadge='success';
          if ($status==='pending') $statusBadge='warning text-dark';
          if ($status==='processing') $statusBadge='info';
          if ($status==='shipped') $statusBadge='primary';
          if ($status==='delivered') $statusBadge='success';
          if ($status==='cancelled') $statusBadge='danger';
        ?>
        <span class="badge bg-<?php echo $statusBadge; ?>"><?php echo ucfirst($status); ?></span>
      </div>
      <form class="row g-2 align-items-end" method="post" action="<?php echo BASE_URL; ?>/admin/order_update_status.php">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo (int)$order['id']; ?>">
        <div class="col-8">
          <label class="form-label">Update Status</label>
          <select class="form-select" name="status">
            <?php foreach (['pending','paid','processing','shipped','delivered','cancelled'] as $s): ?>
              <option value="<?php echo $s; ?>" <?php if ($status===$s) echo 'selected'; ?>><?php echo ucfirst($s); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-4">
          <button class="btn btn-outline-primary w-100" type="submit">Save</button>
        </div>
      </form>
      <div><?php echo nl2br(h($order['address'])); ?></div>
      <div><?php echo h($order['city'] . ', ' . $order['state'] . ' ' . $order['zip']); ?></div>
    </div>
  </div>
</div>
<div class="p-3 bg-white border rounded mt-3">
  <h6>Items</h6>
    <table class="table">
      <thead><tr><th>Product</th><th class="text-end">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Subtotal</th></tr></thead>
      <tbody>
        <?php foreach ($order['items'] as $it): ?>
          <tr>
            <td><?php echo h($it['name']); ?></td>
            <td class="text-end"><?php echo (int)$it['quantity']; ?></td>
            <td class="text-end">₹<?php echo number_format((float)$it['unit_price'], 2); ?></td>
            <td class="text-end">₹<?php echo number_format((float)$it['subtotal'], 2); ?></td>
          </tr>
        <?php endforeach; ?>
        <tr>
          <th colspan="3" class="text-end">Total</th>
          <th class="text-end">₹<?php echo number_format((float)$order['total_amount'], 2); ?></th>
        </tr>
      </tbody>
    </table>
  </div>
  <div class="text-end">
    <?php if (empty($order['confirmed_at'])): ?>
      <form method="post" action="<?php echo BASE_URL; ?>/admin/order_confirm.php" class="d-inline">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="id" value="<?php echo (int)$order['id']; ?>">
        <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i>Confirm Order</button>
      </form>
    <?php else: ?>
      <span class="badge bg-success me-2">Confirmed</span>
    <?php endif; ?>
    <a class="btn btn-outline-secondary" target="_blank" href="<?php echo BASE_URL; ?>/invoice.php?id=<?php echo (int)$order['id']; ?>">View Invoice</a>
  </div>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
