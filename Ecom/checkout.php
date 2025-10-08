<?php
require_once __DIR__ . '/components/header.php';
$cart = cart_totals();
if (empty($cart['items'])) { set_flash('info', 'Your cart is empty.'); header('Location: ' . BASE_URL . '/product_list.php'); exit; }

$errors = [];
// Defaults for form values
$fv = [
  'name' => '', 'email' => '', 'address' => '', 'city' => '', 'state' => '', 'zip' => '', 'payment_method' => 'cod'
];
// Prefill for logged-in users
if (user_logged_in()) {
  $fv['name'] = $_SESSION['user_name'] ?? $fv['name'];
  $fv['email'] = $_SESSION['user_email'] ?? $fv['email'];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verify_csrf()) { $errors[] = 'Invalid CSRF token.'; }
  $fv['name'] = trim($_POST['name'] ?? $fv['name']);
  $fv['email'] = trim($_POST['email'] ?? $fv['email']);
  $fv['address'] = trim($_POST['address'] ?? '');
  $fv['city'] = trim($_POST['city'] ?? '');
  $fv['state'] = trim($_POST['state'] ?? '');
  $fv['zip'] = trim($_POST['zip'] ?? '');
  $fv['payment_method'] = trim($_POST['payment_method'] ?? $fv['payment_method']);

  if ($fv['name']==='') $errors[] = 'Name is required.';
  if (!filter_var($fv['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
  if ($fv['address']==='') $errors[] = 'Address is required.';
  if ($fv['city']==='') $errors[] = 'City is required.';
  if ($fv['state']==='') $errors[] = 'State is required.';
  if ($fv['zip']==='') $errors[] = 'ZIP is required.';

  if (!$errors) {
    // Simulate payment success
    try {
      $order_id = create_order([
        'name' => $fv['name'],
        'email' => $fv['email'],
        'address' => $fv['address'],
        'city' => $fv['city'],
        'state' => $fv['state'],
        'zip' => $fv['zip'],
        'payment_method' => $fv['payment_method'],
      ], $cart);
      cart_clear();
      header('Location: ' . BASE_URL . '/order_confirm.php?id=' . $order_id);
      exit;
    } catch (Throwable $e) {
      $errors[] = $e->getMessage();
    }
  }
}
?>
<h3 class="mb-3">Checkout</h3>
<div class="row g-4">
  <div class="col-lg-7">
    <?php if ($errors): ?>
      <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>' . h($er) . '</li>'; ?></ul></div>
    <?php endif; ?>
    <form method="post" class="vstack gap-3">
      <?php echo csrf_field(); ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input class="form-control" name="name" value="<?php echo h($fv['name']); ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" value="<?php echo h($fv['email']); ?>" required>
        </div>
        <div class="col-12">
          <label class="form-label">Address</label>
          <textarea class="form-control" name="address" rows="2" required><?php echo h($fv['address']); ?></textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label">City</label>
          <input class="form-control" name="city" value="<?php echo h($fv['city']); ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">State</label>
          <input class="form-control" name="state" value="<?php echo h($fv['state']); ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">ZIP</label>
          <input class="form-control" name="zip" value="<?php echo h($fv['zip']); ?>" required>
        </div>
        <div class="col-12">
          <label class="form-label">Payment Method</label>
          <div class="pay-options">
            <label class="pay-card" id="opt-cod">
              <input type="radio" name="payment_method" value="cod" class="form-check-input" <?php echo $fv['payment_method']==='cod'?'checked':''; ?>>
              <i class="bi bi-truck"></i>
              <div>
                <div class="fw-semibold">Cash on Delivery</div>
                <div class="text-muted small">Pay with cash when your order arrives. Status will be <span class="badge bg-warning text-dark">Pending</span> until collected.</div>
              </div>
            </label>
            <label class="pay-card" id="opt-card">
              <input type="radio" name="payment_method" value="card" class="form-check-input" <?php echo $fv['payment_method']==='card'?'checked':''; ?>>
              <i class="bi bi-credit-card"></i>
              <div>
                <div class="fw-semibold">Credit/Debit Card (Simulated)</div>
                <div class="text-muted small">Simulates instant payment. Order will be marked <span class="badge bg-success">Paid</span>.</div>
              </div>
            </label>
          </div>
        </div>
      </div>
      <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle me-1"></i>Place Order</button>
    </form>
  </div>
  <div class="col-lg-5">
    <div class="p-3 bg-white border rounded">
      <h6>Order Summary</h6>
      <ul class="list-group list-group-flush">
        <?php foreach ($cart['items'] as $it): $p=$it['product']; ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <span><?php echo h($p['name']); ?> × <?php echo (int)$it['qty']; ?></span>
            <span>₹<?php echo number_format((float)$it['subtotal'], 2); ?></span>
          </li>
        <?php endforeach; ?>
        <li class="list-group-item d-flex justify-content-between">
          <strong>Total</strong>
          <strong>₹<?php echo number_format((float)$cart['total'], 2); ?></strong>
        </li>
      </ul>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/components/footer.php'; ?>
