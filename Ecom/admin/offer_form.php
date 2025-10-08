<?php
require_once __DIR__ . '/_header.php';
$pdo = get_pdo();

$id = (int)($_GET['id'] ?? 0);
$offer = null;
if ($id) {
  $stmt = $pdo->prepare('SELECT * FROM offers WHERE id = ?');
  $stmt->execute([$id]);
  $offer = $stmt->fetch();
  if (!$offer) { set_flash('warning', 'Offer not found.'); header('Location: ' . BASE_URL . '/admin/offers.php'); exit; }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verify_csrf()) { $errors[] = 'Invalid CSRF token.'; }
  $title = trim($_POST['title'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $start_date = trim($_POST['start_date'] ?? '');
  $end_date = trim($_POST['end_date'] ?? '');
  $is_active = isset($_POST['is_active']) ? 1 : 0;

  if ($title==='') $errors[] = 'Title is required.';

  $imageName = $offer['image'] ?? null;
  if (!empty($_FILES['image']['name'])) {
    $uploaded = upload_image($_FILES['image']);
    if ($uploaded) { $imageName = $uploaded; }
    else { $errors[] = 'Invalid image file. Allowed: JPG, PNG, GIF.'; }
  }

  if (!$errors) {
    if ($id) {
      $stmt = $pdo->prepare('UPDATE offers SET title=?, description=?, image=?, start_date=?, end_date=?, is_active=? WHERE id=?');
      $stmt->execute([$title, $description, $imageName, ($start_date ?: null), ($end_date ?: null), $is_active, $id]);
      set_flash('success', 'Offer updated.');
    } else {
      $stmt = $pdo->prepare('INSERT INTO offers (title, description, image, start_date, end_date, is_active) VALUES (?,?,?,?,?,?)');
      $stmt->execute([$title, $description, $imageName, ($start_date ?: null), ($end_date ?: null), $is_active]);
      set_flash('success', 'Offer created.');
    }
    header('Location: ' . BASE_URL . '/admin/offers.php');
    exit;
  }
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0"><?php echo $id ? 'Edit Offer' : 'Create Offer'; ?></h4>
  <a href="<?php echo BASE_URL; ?>/admin/offers.php" class="btn btn-outline-secondary">Back</a>
</div>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>' . h($er) . '</li>'; ?></ul></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="vstack gap-3">
  <?php echo csrf_field(); ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Title</label>
      <input class="form-control" name="title" value="<?php echo h($offer['title'] ?? ''); ?>" required>
    </div>
    <div class="col-md-3">
      <label class="form-label">Start Date</label>
      <input type="date" class="form-control" name="start_date" value="<?php echo h($offer['start_date'] ?? ''); ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label">End Date</label>
      <input type="date" class="form-control" name="end_date" value="<?php echo h($offer['end_date'] ?? ''); ?>">
    </div>
    <div class="col-12">
      <label class="form-label">Description</label>
      <textarea class="form-control" name="description" rows="4"><?php echo h($offer['description'] ?? ''); ?></textarea>
    </div>
    <div class="col-md-6">
      <label class="form-label">Image</label>
      <input type="file" class="form-control" name="image" accept="image/*">
      <?php if (!empty($offer['image'])): ?>
        <div class="form-text">Current: <?php echo h($offer['image']); ?></div>
      <?php endif; ?>
    </div>
    <div class="col-md-6 d-flex align-items-end">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?php echo !empty($offer['is_active']) ? 'checked' : ''; ?>>
        <label class="form-check-label" for="is_active">Active</label>
      </div>
    </div>
  </div>
  <button class="btn btn-primary" type="submit"><?php echo $id ? 'Update' : 'Create'; ?></button>
</form>
<?php require_once __DIR__ . '/_footer.php'; ?>
