<?php
require_once __DIR__ . '/_header.php';
$pdo = get_pdo();

// KPIs
$totalRevenue = (float)$pdo->query("SELECT COALESCE(SUM(total_amount),0) FROM orders")->fetchColumn();
$totalOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$lowStock = $pdo->query("SELECT COUNT(*) FROM products WHERE stock <= 5")->fetchColumn();
$topProducts = $pdo->query("SELECT p.name, SUM(oi.quantity) as qty FROM order_items oi JOIN products p ON p.id=oi.product_id GROUP BY oi.product_id ORDER BY qty DESC LIMIT 5")->fetchAll();
$recentOrders = $pdo->query("SELECT id, customer_name, total_amount, status, created_at FROM orders ORDER BY created_at DESC LIMIT 8")->fetchAll();
?>
<div class="d-flex align-items-center justify-content-between mb-3">
  <h3 class="m-0">Dashboard</h3>
  <div class="d-flex gap-2">
    <a href="<?php echo BASE_URL; ?>/admin/product_form.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Product</a>
    <a href="<?php echo BASE_URL; ?>/admin/orders.php" class="btn btn-outline-secondary"><i class="bi bi-receipt me-1"></i>View Orders</a>
  </div>
  </div>

<div class="row g-3">
  <div class="col-md-3">
    <div class="p-3 rounded kpi bg-kpi-1">
      <div class="kpi-label">Total Revenue</div>
      <div class="kpi-value">₹<?php echo number_format($totalRevenue, 2); ?></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="p-3 rounded kpi bg-kpi-2">
      <div class="kpi-label">Total Orders</div>
      <div class="kpi-value"><?php echo $totalOrders; ?></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="p-3 rounded kpi bg-kpi-3">
      <div class="kpi-label">Low Stock Items</div>
      <div class="kpi-value"><?php echo (int)$lowStock; ?></div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="p-3 rounded kpi bg-kpi-4">
      <div class="kpi-label">Top Product</div>
      <div class="kpi-value" style="font-size:1rem;line-height:1.2;">
        <?php echo isset($topProducts[0]) ? h($topProducts[0]['name']) . ' (' . (int)$topProducts[0]['qty'] . ')' : '—'; ?>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mt-1">
  <div class="col-lg-8">
    <div class="p-3 bg-white border rounded">
      <h6 class="mb-2">Trends (Last 30 Days)</h6>
      <div class="row g-3">
        <div class="col-md-6">
          <canvas id="revChart" height="160"></canvas>
        </div>
        <div class="col-md-6">
          <canvas id="ordersChart" height="160"></canvas>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="p-3 bg-white border rounded h-100">
      <h6>Top Selling</h6>
      <ul class="list-group list-group-flush">
        <?php foreach ($topProducts as $tp): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <span><?php echo h($tp['name']); ?></span>
            <span class="badge bg-primary rounded-pill"><?php echo (int)$tp['qty']; ?></span>
          </li>
        <?php endforeach; if (!$topProducts): ?>
          <li class="list-group-item text-muted">No data</li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</div>

<div class="row g-3 mt-1">
  <div class="col-lg-8">
    <div class="p-3 bg-white border rounded">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="m-0">Recent Orders</h6>
        <a href="<?php echo BASE_URL; ?>/admin/orders.php" class="small">View all</a>
      </div>
      <div class="table-responsive">
        <table class="table table-sm align-middle">
          <thead><tr><th>ID</th><th>Date</th><th>Customer</th><th>Total</th><th>Status</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($recentOrders as $ro): ?>
              <tr>
                <td>#<?php echo (int)$ro['id']; ?></td>
                <td><?php echo h($ro['created_at']); ?></td>
                <td><?php echo h($ro['customer_name']); ?></td>
                <td>₹<?php echo number_format((float)$ro['total_amount'], 2); ?></td>
                <td><?php echo h(ucfirst($ro['status'])); ?></td>
                <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/order_view.php?id=<?php echo (int)$ro['id']; ?>">View</a></td>
              </tr>
            <?php endforeach; if (!$recentOrders): ?>
              <tr><td colspan="6" class="text-muted">No recent orders</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="p-3 bg-white border rounded h-100">
      <h6>Quick Actions</h6>
      <div class="vstack gap-2">
        <a class="btn btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/product_form.php"><i class="bi bi-plus-lg me-1"></i>New Product</a>
        <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>/admin/reports.php"><i class="bi bi-graph-up me-1"></i>Open Reports</a>
        <a class="btn btn-outline-dark" href="<?php echo BASE_URL; ?>/" target="_blank"><i class="bi bi-box-arrow-up-right me-1"></i>View Storefront</a>
      </div>
    </div>
  </div>
</div>

<script>
(async function(){
  // Revenue chart
  const resRev = await fetch('<?php echo BASE_URL; ?>/admin/api/analytics.php?type=revenues_30');
  const dataRev = await resRev.json();
  new Chart(document.getElementById('revChart'), {
    type: 'line',
    data: { labels: dataRev.labels, datasets: [{ label: 'Revenue', data: dataRev.values, borderColor: '#0d6efd', backgroundColor: 'rgba(13,110,253,.1)', tension:.3 }] },
    options: { plugins:{legend:{display:false}}, scales: { y: { beginAtZero: true } } }
  });

  // Orders count chart
  const resOrd = await fetch('<?php echo BASE_URL; ?>/admin/api/analytics.php?type=orders_30');
  const dataOrd = await resOrd.json();
  new Chart(document.getElementById('ordersChart'), {
    type: 'bar',
    data: { labels: dataOrd.labels, datasets: [{ label: 'Orders', data: dataOrd.values, backgroundColor: 'rgba(25,135,84,.6)' }] },
    options: { plugins:{legend:{display:false}}, scales: { y: { beginAtZero: true, precision:0 } } }
  });
})();
</script>
<?php require_once __DIR__ . '/_footer.php'; ?>
