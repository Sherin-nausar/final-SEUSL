<?php
require_once __DIR__ . '/_header.php';
$pdo = get_pdo();

$q = trim($_GET['q'] ?? '');
$where = '';$params=[];
if ($q !== '') { $where = 'WHERE name LIKE ?'; $params[] = "%$q%"; }

$stmt = $pdo->prepare('SELECT * FROM categories ' . $where . ' ORDER BY name');
try { $stmt->execute($params); $rows = $stmt->fetchAll(); }
catch (Throwable $e) { $rows = []; set_flash('warning', 'Categories table missing. See SQL instructions below.'); }
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0">Categories</h4>
  <div class="d-flex gap-2">
    <a href="<?php echo BASE_URL; ?>/admin/category_form.php" class="btn btn-primary">Add Category</a>
  </div>
</div>
<form class="row g-2 mb-3" method="get">
  <div class="col-md-4"><input class="form-control" name="q" placeholder="Search categories" value="<?php echo h($q); ?>"></div>
  <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>#</th><th>Name</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?php echo (int)$r['id']; ?></td>
          <td><?php echo h($r['name']); ?></td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/category_form.php?id=<?php echo (int)$r['id']; ?>">Edit</a>
            <form class="d-inline" method="post" action="<?php echo BASE_URL; ?>/admin/category_delete.php" onsubmit="return confirm('Delete this category?');">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
              <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; if (!$rows): ?>
        <tr><td colspan="3" class="text-muted">No categories found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/_footer.php'; ?>
