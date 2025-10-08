<?php
require_once __DIR__ . '/components/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verify_csrf()) { set_flash('danger', 'Invalid CSRF token.'); header('Location: ' . BASE_URL . '/cart.php'); exit; }
  $action = $_POST['action'] ?? '';
  $pid = (int)($_POST['product_id'] ?? 0);
  if ($action === 'update') {
    $qty = max(0, (int)($_POST['qty'] ?? 0));
    cart_update($pid, $qty);
    set_flash('success', 'Cart updated.');
  } elseif ($action === 'remove') {
    cart_remove($pid);
    set_flash('success', 'Item removed.');
  } elseif ($action === 'clear') {
    cart_clear();
    set_flash('success', 'Cart cleared.');
  }
  header('Location: ' . BASE_URL . '/cart.php');
  exit;
}
$cart = cart_totals();
?>
<h3 class="mb-3">Your Cart</h3>
<?php if (empty($cart['items'])): ?>
  <div class="alert alert-info">Your cart is empty. <a href="<?php echo BASE_URL; ?>/product_list.php">Continue shopping</a>.</div>
<?php else: ?>
  <form method="post">
    <?php echo csrf_field(); ?>
    <div class="table-responsive">
      <table class="table table-cart align-middle">
        <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($cart['items'] as $it): $p = $it['product']; ?>
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <?php if (!empty($p['image'])): ?><img src="<?php echo BASE_URL; ?>/uploads/<?php echo h($p['image']); ?>" alt=""><?php endif; ?>
                  <a href="<?php echo BASE_URL; ?>/product_detail.php?id=<?php echo (int)$p['id']; ?>"><?php echo h($p['name']); ?></a>
                </div>
              </td>
              <td>₹<?php echo number_format((float)$p['price'], 2); ?></td>
              <td style="max-width:120px;">
                <div class="input-group">
                  <input type="number" name="qty" class="form-control" value="<?php echo (int)$it['qty']; ?>" min="0">
                  <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>">
                  <button class="btn btn-outline-secondary" name="action" value="update">Update</button>
                </div>
              </td>
              <td>₹<?php echo number_format((float)$it['subtotal'], 2); ?></td>
              <td class="text-end"><button class="btn btn-outline-danger btn-sm" name="action" value="remove">Remove</button></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center">
      <button class="btn btn-outline-secondary" name="action" value="clear">Clear Cart</button>
      <div class="h5 m-0">Total: ₹<?php echo number_format((float)$cart['total'], 2); ?></div>
    </div>
  </form>
  <div class="mt-3 text-end">
    <a href="<?php echo BASE_URL; ?>/checkout.php" class="btn btn-primary">Proceed to Checkout</a>
  </div>
<?php endif; ?>
<?php require_once __DIR__ . '/components/footer.php'; ?>
