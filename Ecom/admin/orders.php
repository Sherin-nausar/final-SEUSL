<?php
require_once __DIR__ . '/_header.php';
$pdo = get_pdo();

$q = trim($_GET['q'] ?? '');
$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$where = [];$params = [];
if ($q !== '') { $where[] = '(customer_name LIKE ? OR email LIKE ? OR id = ?)'; $params[] = "%$q%"; $params[] = "%$q%"; $params[] = ctype_digit($q) ? (int)$q : 0; }
if ($from !== '') { $where[] = 'DATE(created_at) >= ?'; $params[] = $from; }
if ($to !== '') { $where[] = 'DATE(created_at) <= ?'; $params[] = $to; }
$sqlBase = 'FROM orders';
if ($where) $sqlBase .= ' WHERE ' . implode(' AND ', $where);

$stmtCount = $pdo->prepare('SELECT COUNT(*) ' . $sqlBase);
$stmtCount->execute($params);
$total = (int)$stmtCount->fetchColumn();
$pages = max(1, (int)ceil($total/$perPage));

$stmt = $pdo->prepare('SELECT * ' . $sqlBase . ' ORDER BY created_at DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$offset);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0">Orders</h4>
</div>
<form class="row g-2 mb-3" method="get">
  <div class="col-md-4"><input class="form-control" name="q" placeholder="Search by customer/email/order id" value="<?php echo h($q); ?>"></div>
  <div class="col-md-3"><input type="date" class="form-control" name="from" value="<?php echo h($from); ?>" placeholder="From"></div>
  <div class="col-md-3"><input type="date" class="form-control" name="to" value="<?php echo h($to); ?>" placeholder="To"></div>
  <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>ID</th><th>Date</th><th>Customer</th><th>Email</th><th>Total</th><th>Payment</th><th>Status</th><th>Confirmed</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td>#<?php echo (int)$r['id']; ?></td>
          <td><?php echo h($r['created_at']); ?></td>
          <td><?php echo h($r['customer_name']); ?></td>
          <td><?php echo h($r['email']); ?></td>
          <td>₹<?php echo number_format((float)$r['total_amount'],2); ?></td>
          <td><?php echo h(strtoupper($r['payment_method'])); ?></td>
          <td>
            <?php if ($r['status']==='paid'): ?>
              <span class="badge bg-success">Paid</span>
            <?php else: ?>
              <span class="badge bg-warning text-dark">Pending</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if (!empty($r['confirmed_at'])): ?>
              <span class="badge bg-success">Yes</span>
            <?php else: ?>
              <span class="badge bg-secondary">No</span>
            <?php endif; ?>
          </td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/order_view.php?id=<?php echo (int)$r['id']; ?>">View</a>
            <a class="btn btn-sm btn-outline-secondary" href="<?php echo BASE_URL; ?>/invoice.php?id=<?php echo (int)$r['id']; ?>" target="_blank">Invoice</a>
            <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete(<?php echo (int)$r['id']; ?>)">Delete</button>
          </td>
        </tr>
      <?php endforeach; if (!$rows): ?>
        <tr><td colspan="9" class="text-center text-muted">No orders found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<script>
function confirmDelete(orderId) {
    if (confirm('Are you sure you want to delete this order? This action cannot be undone.')) {
        window.location.href = '<?php echo BASE_URL; ?>/admin/order_delete.php?id=' + orderId;
    }
}
</script>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <?php 
        echo $_SESSION['success'];
        unset($_SESSION['success']);
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
        <?php 
        echo $_SESSION['error'];
        unset($_SESSION['error']);
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<nav>
  <ul class="pagination">
    <?php for($i=1;$i<=$pages;$i++): $qs=$_GET; $qs['page']=$i; ?>
      <li class="page-item <?php if ($i===$page) echo 'active'; ?>"><a class="page-link" href="?<?php echo http_build_query($qs); ?>"><?php echo $i; ?></a></li>
    <?php endfor; ?>
  </ul>
</nav>
<?php require_once __DIR__ . '/_footer.php'; ?>
