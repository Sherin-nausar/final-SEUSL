<?php
require_once __DIR__ . '/components/header.php';

$filters = [
  'category' => $_GET['category'] ?? '',
  'q' => $_GET['q'] ?? '',
  'min' => $_GET['min'] ?? '',
  'max' => $_GET['max'] ?? ''
];
$sort = $_GET['sort'] ?? 'newest';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$total = count_products($filters);
$offset = ($page - 1) * $perPage;
$products = get_products($filters, $sort, $perPage, $offset);
$categories = get_categories();
$pages = max(1, (int)ceil($total / $perPage));
?>
<div class="row g-4">
  <div class="col-lg-3">
    <div class="p-3 bg-white border rounded">
      <h6 class="mb-3">Filters</h6>
      <form method="get" class="vstack gap-2">
        <input type="hidden" name="q" value="<?php echo h($filters['q']); ?>">
        <div>
          <label class="form-label">Category</label>
          <select name="category" class="form-select">
            <option value="">All</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?php echo h($cat); ?>" <?php if ($filters['category']===$cat) echo 'selected'; ?>><?php echo h($cat); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="row g-2">
          <div class="col">
            <label class="form-label">Min Price</label>
            <input type="number" step="0.01" class="form-control" name="min" value="<?php echo h($filters['min']); ?>">
          </div>
          <div class="col">
            <label class="form-label">Max Price</label>
            <input type="number" step="0.01" class="form-control" name="max" value="<?php echo h($filters['max']); ?>">
          </div>
        </div>
        <div>
          <label class="form-label">Sort</label>
          <select name="sort" class="form-select">
            <option value="newest" <?php if ($sort==='newest') echo 'selected'; ?>>Newest</option>
            <option value="price_asc" <?php if ($sort==='price_asc') echo 'selected'; ?>>Price: Low to High</option>
            <option value="price_desc" <?php if ($sort==='price_desc') echo 'selected'; ?>>Price: High to Low</option>
          </select>
        </div>
        <button class="btn btn-primary w-100" type="submit">Apply</button>
      </form>
    </div>
  </div>
  <div class="col-lg-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="m-0">Products</h5>
      <div class="text-muted small"><?php echo ($offset+1) . '-' . min($offset+$perPage, $total) . ' of ' . $total; ?></div>
    </div>
    <div class="row g-3">
      <?php foreach ($products as $p): ?>
        <div class="col-6 col-md-4">
          <div class="card product-card h-100">
            <?php if (!empty($p['image'])): ?>
              <img src="<?php echo BASE_URL; ?>/uploads/<?php echo h($p['image']); ?>" class="card-img-top" alt="<?php echo h($p['name']); ?>">
            <?php else: ?>
              <svg class="bd-placeholder-img card-img-top" width="100%" height="160" xmlns="http://www.w3.org/2000/svg" role="img"><rect width="100%" height="100%" fill="#e9ecef"/></svg>
            <?php endif; ?>
            <div class="card-body d-flex flex-column">
              <h6 class="card-title mb-1"><?php echo h($p['name']); ?></h6>
              <div class="price mb-2">₹<?php echo number_format((float)$p['price'], 2); ?></div>
              <a href="<?php echo BASE_URL; ?>/product_detail.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-outline-primary mt-auto">View</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <nav class="mt-3">
      <ul class="pagination">
        <?php for ($i=1; $i<=$pages; $i++): $qs = $_GET; $qs['page']=$i; ?>
          <li class="page-item <?php if ($i===$page) echo 'active'; ?>">
            <a class="page-link" href="?<?php echo http_build_query($qs); ?>"><?php echo $i; ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  </div>
</div>
<?php require_once __DIR__ . '/components/footer.php'; ?>
