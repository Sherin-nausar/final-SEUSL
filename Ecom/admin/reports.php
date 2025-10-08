<?php
require_once __DIR__ . '/_header.php';
$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');
?>
<h4 class="mb-3">Reports & Analytics</h4>
<form class="row g-2 align-items-end mb-3" method="get">
  <div class="col-md-3">
    <label class="form-label">From</label>
    <input type="date" class="form-control" name="from" value="<?php echo h($from); ?>">
  </div>
  <div class="col-md-3">
    <label class="form-label">To</label>
    <input type="date" class="form-control" name="to" value="<?php echo h($to); ?>">
  </div>
  <div class="col-md-3">
    <button class="btn btn-primary">Update</button>
  </div>
  <div class="col-md-3 text-md-end">
    <a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>/admin/export_sales_csv.php?from=<?php echo urlencode($from); ?>&to=<?php echo urlencode($to); ?>">Export Sales CSV</a>
    <a class="btn btn-outline-secondary ms-2" href="<?php echo BASE_URL; ?>/admin/export_inventory_csv.php">Export Inventory CSV</a>
  </div>
</form>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="p-3 bg-white border rounded">
      <h6>Revenue</h6>
      <canvas id="revenueChart" height="120"></canvas>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="p-3 bg-white border rounded">
      <h6>Product Performance</h6>
      <canvas id="productChart" height="120"></canvas>
    </div>
  </div>
</div>

<div class="row g-3 mt-1">
  <div class="col-lg-6">
    <div class="p-3 bg-white border rounded">
      <h6>Low Stock Alerts (≤ 5)</h6>
      <div class="table-responsive">
        <table class="table table-sm">
          <thead><tr><th>Product</th><th>Stock</th></tr></thead>
          <tbody>
          <?php $pdo=get_pdo(); $rows=$pdo->query("SELECT name, stock FROM products WHERE stock <= 5 ORDER BY stock ASC, name ASC")->fetchAll(); ?>
          <?php foreach ($rows as $r): ?>
            <tr><td><?php echo h($r['name']); ?></td><td><?php echo (int)$r['stock']; ?></td></tr>
          <?php endforeach; if (!$rows): ?>
            <tr><td colspan="2" class="text-muted">No low stock items</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
(async function(){
  const base = '<?php echo BASE_URL; ?>/admin/api/analytics.php';
  const params = new URLSearchParams({ from: '<?php echo h($from); ?>', to: '<?php echo h($to); ?>' });

  const revRes = await fetch(base + '?type=revenue_range&' + params.toString());
  const rev = await revRes.json();
  new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: { labels: rev.labels, datasets: [{ label: 'Revenue', data: rev.values, backgroundColor: 'rgba(13,110,253,.5)' }] },
    options: { scales: { y: { beginAtZero: true } } }
  });

  const prodRes = await fetch(base + '?type=product_performance&' + params.toString());
  const prod = await prodRes.json();
  new Chart(document.getElementById('productChart'), {
    type: 'doughnut',
    data: { labels: prod.labels, datasets: [{ data: prod.values, backgroundColor: ['#0d6efd','#20c997','#ffc107','#dc3545','#6f42c1','#0dcaf0'] }] },
    options: { plugins: { legend: { position: 'bottom' } } }
  });
})();
</script>
<?php require_once __DIR__ . '/_footer.php'; ?>
