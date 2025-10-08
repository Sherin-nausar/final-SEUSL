<?php
require_once __DIR__ . '/components/header.php';
$id = (int)($_GET['id'] ?? 0);
$order = $id ? get_order($id) : null;
if (!$order) { echo '<div class="alert alert-warning">Invoice not found.</div>'; require_once __DIR__ . '/components/footer.php'; exit; }
?>
<div class="bg-white p-4 border rounded">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h4 class="mb-0"><?php echo APP_NAME; ?></h4>
      <small class="text-muted">Order Invoice</small>
    </div>
    <div class="text-end">
      <button class="btn btn-sm btn-outline-secondary no-print" onclick="window.print()">Print</button>
    </div>
  </div>
  <hr>
  <div class="row">
    <div class="col-md-6">
      <h6>Bill To:</h6>
      <p class="mb-1"><?php echo h($order['customer_name']); ?></p>
      <p class="mb-1"><?php echo nl2br(h($order['address'])); ?></p>
      <p class="mb-1"><?php echo h($order['city'] . ', ' . $order['state'] . ' ' . $order['zip']); ?></p>
      <p class="mb-1"><?php echo h($order['email']); ?></p>
    </div>
    <div class="col-md-6 text-md-end">
      <p class="mb-1"><strong>Invoice #:</strong> <?php echo (int)$order['id']; ?></p>
      <p class="mb-1"><strong>Date:</strong> <?php echo date('Y-m-d', strtotime($order['created_at'])); ?></p>
      <p class="mb-1"><strong>Payment:</strong> <?php echo h(strtoupper($order['payment_method'])); ?></p>
      <p class="mb-1"><strong>Status:</strong> <?php echo h(ucfirst($order['status'])); ?></p>
    </div>
  </div>
  <div class="table-responsive mt-3">
    <table class="table table-bordered">
      <thead><tr><th>Item</th><th class="text-end">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Subtotal</th></tr></thead>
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
    </table>
  </div>
  <p class="text-center text-muted mt-4">Thank you for shopping with us!</p>
</div>
<?php require_once __DIR__ . '/components/footer.php'; ?>
