<?php
require_once __DIR__ . '/components/header.php';
$featured = get_products([], 'newest', 8, 0);
$categories = get_categories();
// New Arrivals (latest products)
$newArrivals = get_products([], 'newest', 8, 0);
// Best Sellers (by total quantity sold)
$pdo = get_pdo();
$bestRows = $pdo->query("SELECT p.*, COALESCE(SUM(oi.quantity),0) as sold_qty FROM products p LEFT JOIN order_items oi ON oi.product_id=p.id GROUP BY p.id ORDER BY sold_qty DESC, p.created_at DESC LIMIT 8")->fetchAll();
// Offers
$offers = get_active_offers(3);
?>
<div class="hero rounded-3 p-5 mb-4 text-white">
  <div class="row align-items-center g-3">
    <div class="col-lg-8">
      <h1 class="display-6 mb-2">Welcome to <?php echo APP_NAME; ?></h1>
      <p class="lead mb-3">Discover new arrivals and best sellers at great prices.</p>
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-light text-dark" href="<?php echo BASE_URL; ?>/product_list.php"><i class="bi bi-shop-window me-1"></i>Start Shopping</a>

      </div>
    </div>
    <div class="col-lg-4">
      <div class="bg-white bg-opacity-10 rounded p-3">
        <div class="fw-semibold mb-2">Browse by Category</div>
        <div class="d-flex flex-wrap gap-2">
          <?php foreach ($categories as $cat): ?>
            <a class="badge rounded-pill text-bg-light text-dark px-3 py-2" href="<?php echo BASE_URL; ?>/product_list.php?category=<?php echo urlencode($cat); ?>"><?php echo h($cat); ?></a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
  <div class="small mt-3"><i class="bi bi-truck me-1"></i>Fast shipping • <i class="bi bi-shield-check ms-2 me-1"></i>Secure checkout • <i class="bi bi-arrow-repeat ms-2 me-1"></i>Easy returns</div>
</div>

<?php if ($offers): ?>
  <div class="mb-4">
    <div class="row g-3">
      <?php foreach ($offers as $of): ?>
        <div class="col-12 col-md-4">
          <div class="card h-100 border-0" style="background:linear-gradient(135deg,#fff7e6,#ffe8cc)">
            <div class="card-body d-flex flex-column">
              <div class="d-flex align-items-start justify-content-between">
                <h5 class="card-title mb-2 text-dark">
                  <i class="bi bi-percent text-warning me-1"></i><?php echo h($of['title']); ?>
                </h5>
                <?php if (!empty($of['image'])): ?>
                  <img src="<?php echo BASE_URL; ?>/uploads/<?php echo h($of['image']); ?>" alt="" style="height:40px; border-radius:6px;"/>
                <?php endif; ?>
              </div>
              <?php if (!empty($of['description'])): ?><div class="text-muted small mb-2"><?php echo nl2br(h($of['description'])); ?></div><?php endif; ?>
              <?php if (!empty($of['start_date']) || !empty($of['end_date'])): ?>
                <div class="small text-muted mt-auto">
                  Valid <?php echo h($of['start_date'] ?: 'now'); ?><?php if (!empty($of['end_date'])) echo ' to ' . h($of['end_date']); ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

<h3 class="mb-3">Featured Products</h3>
<div class="row g-3">
  <?php foreach ($featured as $p): ?>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="card product-card h-100">
        <?php if (!empty($p['image'])): ?>
          <img src="<?php echo BASE_URL; ?>/uploads/<?php echo h($p['image']); ?>" class="card-img-top" alt="<?php echo h($p['name']); ?>">
        <?php else: ?>
          <svg class="bd-placeholder-img card-img-top" width="100%" height="180" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#e9ecef"/><text x="50%" y="50%" fill="#6c757d" dy=".3em" text-anchor="middle">No Image</text></svg>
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

<div class="d-flex justify-content-between align-items-center mt-4 mb-2">
  <h4 class="m-0">New Arrivals</h4>
  <a class="small" href="<?php echo BASE_URL; ?>/product_list.php">View all</a>
  </div>
<div class="row g-3">
  <?php foreach ($newArrivals as $p): ?>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="card product-card h-100">
        <?php if (!empty($p['image'])): ?>
          <img src="<?php echo BASE_URL; ?>/uploads/<?php echo h($p['image']); ?>" class="card-img-top" alt="<?php echo h($p['name']); ?>">
        <?php else: ?>
          <svg class="bd-placeholder-img card-img-top" width="100%" height="160" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="#e9ecef"/></svg>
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

<div class="d-flex justify-content-between align-items-center mt-4 mb-2">
  <h4 class="m-0">Best Sellers</h4>
  <a class="small" href="<?php echo BASE_URL; ?>/product_list.php?sort=popular">View all</a>
  </div>
<div class="row g-3">
  <?php foreach ($bestRows as $p): ?>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="card product-card h-100">
        <?php if (!empty($p['image'])): ?>
          <img src="<?php echo BASE_URL; ?>/uploads/<?php echo h($p['image']); ?>" class="card-img-top" alt="<?php echo h($p['name']); ?>">
        <?php else: ?>
          <svg class="bd-placeholder-img card-img-top" width="100%" height="160" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder" preserveAspectRatio="xMidYMid slice" focusable="false"><rect width="100%" height="100%" fill="#e9ecef"/></svg>
        <?php endif; ?>
        <div class="card-body d-flex flex-column">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <h6 class="card-title mb-0"><?php echo h($p['name']); ?></h6>
            <span class="badge bg-primary">Sold <?php echo (int)($p['sold_qty'] ?? 0); ?></span>
          </div>
          <div class="price mb-2">₹<?php echo number_format((float)$p['price'], 2); ?></div>
          <a href="<?php echo BASE_URL; ?>/product_detail.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-outline-primary mt-auto">View</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/components/footer.php'; ?>
