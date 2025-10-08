<?php
require_once __DIR__ . '/_header.php';
$pdo = get_pdo();

$id = (int)($_GET['id'] ?? 0);
$row = null;
if ($id) {
  try {
    $s = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $s->execute([$id]);
    $row = $s->fetch();
    if (!$row) { set_flash('warning', 'Category not found.'); header('Location: ' . BASE_URL . '/admin/categories.php'); exit; }
  } catch (Throwable $e) {
    set_flash('danger', 'Categories table missing. Create it first.');
  }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verify_csrf()) { $errors[] = 'Invalid CSRF token.'; }
  $name = trim($_POST['name'] ?? '');
  if ($name === '') $errors[] = 'Category name is required.';

  if (!$errors) {
    try {
      if ($id) {
        $st = $pdo->prepare('UPDATE categories SET name = ? WHERE id = ?');
        $st->execute([$name, $id]);
        set_flash('success', 'Category updated.');
      } else {
        $st = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
        $st->execute([$name]);
        set_flash('success', 'Category created.');
      }
      header('Location: ' . BASE_URL . '/admin/categories.php');
      exit;
    } catch (Throwable $e) {
      $errors[] = 'Error saving category. Ensure the table exists.';
    }
  }
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0"><?php echo $id ? 'Edit Category' : 'Add Category'; ?></h4>
  <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>/admin/categories.php">Back</a>
</div>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>' . h($er) . '</li>'; ?></ul></div><?php endif; ?>
<form method="post" class="vstack gap-3">
  <?php echo csrf_field(); ?>
  <div>
    <label class="form-label">Category Name</label>
    <input class="form-control" name="name" value="<?php echo h($row['name'] ?? ''); ?>" required>
  </div>
  <button class="btn btn-primary" type="submit"><?php echo $id ? 'Update' : 'Create'; ?></button>
</form>
<?php require_once __DIR__ . '/_footer.php'; ?>
