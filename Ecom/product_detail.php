<?php
require_once __DIR__ . '/components/header.php';
if (!verify_csrf()) { set_flash('danger', 'Invalid CSRF token.'); header('Location: ' . BASE_URL . '/product_list.php'); exit; }
$id = (int)($_GET['id'] ?? 0);
$product = $id ? get_product($id) : null;
if (!$product) { set_flash('warning', 'Product not found.'); header('Location: ' . BASE_URL . '/product_list.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $qty = max(1, (int)($_POST['qty'] ?? 1));
  cart_add($product['id'], $qty);
  set_flash('success', 'Added to cart.');
  header('Location: ' . BASE_URL . '/cart.php');
  exit;
}
?>
<div class="row g-4">
  <div class="col-md-6">
    <?php if (!empty($product['image'])): ?>
      <img class="img-fluid rounded border" src="<?php echo BASE_URL; ?>/uploads/<?php echo h($product['image']); ?>" alt="<?php echo h($product['name']); ?>">
    <?php else: ?>
      <div class="bg-white border rounded d-flex align-items-center justify-content-center" style="height:320px;">No Image</div>
    <?php endif; ?>
  </div>
  <div class="col-md-6">
    <h3><?php echo h($product['name']); ?></h3>
    <div class="price h4">₹<?php echo number_format((float)$product['price'], 2); ?></div>
    <p class="text-muted">Stock: <?php echo (int)$product['stock']; ?></p>
    <p><?php echo nl2br(h($product['description'] ?? '')); ?></p>

    <form method="post" class="row g-2 align-items-end">
      <?php echo csrf_field(); ?>
      <div class="col-auto">
        <label class="form-label">Quantity</label>
        <input type="number" name="qty" class="form-control" value="1" min="1" max="<?php echo (int)$product['stock']; ?>">
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-primary">Add to Cart</button>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/components/footer.php'; ?>
