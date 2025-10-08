<?php
require_once __DIR__ . '/_header.php';
$pdo = get_pdo();

$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

$where = [];$params=[];
if ($q !== '') { $where[] = '(name LIKE ? OR description LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($category !== '') { $where[] = 'category = ?'; $params[] = $category; }
$sqlBase = 'FROM products';
if ($where) $sqlBase .= ' WHERE ' . implode(' AND ', $where);
$total = (int)$pdo->prepare('SELECT COUNT(*) ' . $sqlBase)->execute($params) ?: 0;
$stmtCount = $pdo->prepare('SELECT COUNT(*) ' . $sqlBase);
$stmtCount->execute($params);
$total = (int)$stmtCount->fetchColumn();
$pages = max(1, (int)ceil($total/$perPage));

$stmt = $pdo->prepare('SELECT * ' . $sqlBase . ' ORDER BY created_at DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$offset);
$stmt->execute($params);
$rows = $stmt->fetchAll();
$categories = get_categories();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0">Products</h4>
  <div class="d-flex gap-2">
    <a href="<?php echo BASE_URL; ?>/admin/category_form.php" class="btn btn-outline-primary">Add Category</a>
    <a href="<?php echo BASE_URL; ?>/admin/product_form.php" class="btn btn-primary">Add Product</a>
  </div>
</div>
<form class="row g-2 mb-3" method="get">
  <div class="col-md-4"><input class="form-control" name="q" placeholder="Search name/description" value="<?php echo h($q); ?>"></div>
  <div class="col-md-3">
    <select class="form-select" name="category">
      <option value="">All Categories</option>
      <?php foreach ($categories as $cat): ?>
        <option value="<?php echo h($cat); ?>" <?php if ($category===$cat) echo 'selected'; ?>><?php echo h($cat); ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>ID</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Updated</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?php echo (int)$r['id']; ?></td>
          <td style="width:70px;">
            <?php if (!empty($r['image'])): ?><img src="<?php echo BASE_URL; ?>/uploads/<?php echo h($r['image']); ?>" style="width:60px;height:60px;object-fit:cover;border-radius:4px;"><?php endif; ?>
          </td>
          <td><?php echo h($r['name']); ?></td>
          <td><?php echo h($r['category']); ?></td>
          <td>₹<?php echo number_format((float)$r['price'],2); ?></td>
          <td><?php echo (int)$r['stock']; ?></td>
          <td><?php echo h($r['updated_at']); ?></td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/product_form.php?id=<?php echo (int)$r['id']; ?>">Edit</a>
            <form class="d-inline" method="post" action="<?php echo BASE_URL; ?>/admin/product_delete.php" onsubmit="return confirm('Delete this product?');">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
              <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; if (!$rows): ?>
        <tr><td colspan="8" class="text-center text-muted">No products found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<nav>
  <ul class="pagination">
    <?php for($i=1;$i<=$pages;$i++): $qs=$_GET; $qs['page']=$i; ?>
      <li class="page-item <?php if ($i===$page) echo 'active'; ?>"><a class="page-link" href="?<?php echo http_build_query($qs); ?>"><?php echo $i; ?></a></li>
    <?php endfor; ?>
  </ul>
</nav>
<?php require_once __DIR__ . '/_footer.php'; ?>
