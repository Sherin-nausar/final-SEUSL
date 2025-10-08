<?php
require_once __DIR__ . '/_header.php';
$pdo = get_pdo();
$categories = get_categories();

$id = (int)($_GET['id'] ?? 0);
$product = null;
if ($id) {
  $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
  $stmt->execute([$id]);
  $product = $stmt->fetch();
  if (!$product) { set_flash('warning', 'Product not found.'); header('Location: ' . BASE_URL . '/admin/products.php'); exit; }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verify_csrf()) { $errors[] = 'Invalid CSRF token.'; }
  $name = trim($_POST['name'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $price = (float)($_POST['price'] ?? 0);
  $category = trim($_POST['category'] ?? '');
  $stock = max(0, (int)($_POST['stock'] ?? 0));

  if ($name==='') $errors[] = 'Name is required.';
  if ($price<=0) $errors[] = 'Price must be greater than 0.';
  // Validate category must be one from the DB list
  if (!in_array($category, $categories, true)) {
    $errors[] = 'Please select a valid category.';
  }

  $imageName = $product['image'] ?? null;
  if (!empty($_FILES['image']['name'])) {
    $uploaded = upload_image($_FILES['image']);
    if ($uploaded) { $imageName = $uploaded; }
    else { $errors[] = 'Invalid image file. Allowed: JPG, PNG, GIF.'; }
  }

  if (!$errors) {
    if ($id) {
      $stmt = $pdo->prepare('UPDATE products SET name=?, description=?, price=?, category=?, stock=?, image=? WHERE id=?');
      $stmt->execute([$name, $description, $price, $category, $stock, $imageName, $id]);
      set_flash('success', 'Product updated.');
    } else {
      $stmt = $pdo->prepare('INSERT INTO products (name, description, price, category, stock, image) VALUES (?,?,?,?,?,?)');
      $stmt->execute([$name, $description, $price, $category, $stock, $imageName]);
      set_flash('success', 'Product created.');
    }
    header('Location: ' . BASE_URL . '/admin/products.php');
    exit;
  }
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0"><?php echo $id ? 'Edit Product' : 'Add Product'; ?></h4>
  <a href="<?php echo BASE_URL; ?>/admin/products.php" class="btn btn-outline-secondary">Back</a>
</div>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>' . h($er) . '</li>'; ?></ul></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="vstack gap-3">
  <?php echo csrf_field(); ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Name</label>
      <input class="form-control" name="name" value="<?php echo h($product['name'] ?? ''); ?>" required>
    </div>
    <div class="col-md-3">
      <label class="form-label">Price</label>
      <input type="number" step="0.01" class="form-control" name="price" value="<?php echo h($product['price'] ?? ''); ?>" required>
    </div>
    <div class="col-md-3">
      <label class="form-label">Stock</label>
      <input type="number" class="form-control" name="stock" value="<?php echo h($product['stock'] ?? ''); ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Category</label>
      <select class="form-select" name="category" required>
        <option value="" disabled <?php echo empty($product['category']) ? 'selected' : ''; ?>>Select a category</option>
        <?php foreach ($categories as $cat): ?>
          <option value="<?php echo h($cat); ?>" <?php echo (!empty($product['category']) && $product['category']===$cat) ? 'selected' : ''; ?>><?php echo h($cat); ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (!$categories): ?><div class="form-text text-danger">No categories found. Please <a href="<?php echo BASE_URL; ?>/admin/categories.php">create a category</a> first.</div><?php endif; ?>
    </div>
    <div class="col-12">
      <label class="form-label">Description</label>
      <textarea class="form-control" name="description" rows="4"><?php echo h($product['description'] ?? ''); ?></textarea>
    </div>
    <div class="col-md-6">
      <label class="form-label">Image</label>
      <input type="file" class="form-control" name="image" accept="image/*">
      <?php if (!empty($product['image'])): ?>
        <div class="form-text">Current: <?php echo h($product['image']); ?></div>
      <?php endif; ?>
    </div>
  </div>
  <button class="btn btn-primary" type="submit" <?php echo !$categories ? 'disabled' : ''; ?>><?php echo $id ? 'Update' : 'Create'; ?></button>
</form>
<?php require_once __DIR__ . '/_footer.php'; ?>
