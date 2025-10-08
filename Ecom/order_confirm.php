<?php
require_once __DIR__ . '/components/header.php';
$id = (int)($_GET['id'] ?? 0);
$order = $id ? get_order($id) : null;
if (!$order) { set_flash('warning', 'Order not found.'); header('Location: ' . BASE_URL . '/index.php'); exit; }
?>
<div class="text-center">
  <div class="display-6 mb-2">Thank you for your order!</div>
  <p class="text-muted">Your order ID is <strong>#<?php echo (int)$order['id']; ?></strong></p>
  <div class="my-4">
    <a href="<?php echo BASE_URL; ?>/invoice.php?id=<?php echo (int)$order['id']; ?>" class="btn btn-outline-secondary">View/Print Invoice</a>
    <a href="<?php echo BASE_URL; ?>/product_list.php" class="btn btn-primary ms-2">Continue Shopping</a>
  </div>
</div>
<div class="mt-4">
  <h5>Order Summary</h5>
  <ul class="list-group list-group-flush">
    <?php foreach ($order['items'] as $it): ?>
      <li class="list-group-item d-flex justify-content-between">
        <span><?php echo h($it['name']); ?> × <?php echo (int)$it['quantity']; ?></span>
        <span>₹<?php echo number_format((float)$it['subtotal'], 2); ?></span>
      </li>
    <?php endforeach; ?>
    <li class="list-group-item d-flex justify-content-between">
      <strong>Total</strong>
      <strong>₹<?php echo number_format((float)$order['total_amount'], 2); ?></strong>
    </li>
  </ul>
</div>
<?php require_once __DIR__ . '/components/footer.php'; ?>
