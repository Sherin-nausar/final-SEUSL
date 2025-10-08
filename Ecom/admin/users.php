<?php
require_once __DIR__ . '/_header.php';
$pdo = get_pdo();

$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$per = 12; $off = ($page-1)*$per;

$where = 'WHERE 1';
$params = [];
if ($q !== '') {
  $where .= ' AND (name LIKE ? OR email LIKE ?)';
  $like = "%$q%"; $params[] = $like; $params[] = $like;
}

$total = (int)$pdo->prepare("SELECT COUNT(*) FROM users $where")->execute($params) ?: 0;
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM users $where");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $per));

$stmt = $pdo->prepare("SELECT * FROM users $where ORDER BY created_at DESC LIMIT $per OFFSET $off");
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0">Users</h4>
  <form class="d-flex" method="get">
    <input class="form-control me-2" name="q" placeholder="Search by name/email" value="<?php echo h($q); ?>">
    <button class="btn btn-outline-secondary">Search</button>
  </form>
</div>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Active</th><th>Joined</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td>#<?php echo (int)$r['id']; ?></td>
          <td><?php echo h($r['name']); ?></td>
          <td><?php echo h($r['email']); ?></td>
          <td><?php echo $r['is_active'] ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>'; ?></td>
          <td><?php echo h($r['created_at']); ?></td>
          <td class="text-end">
            <form method="post" action="<?php echo BASE_URL; ?>/admin/user_toggle.php" class="d-inline">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
              <input type="hidden" name="active" value="<?php echo $r['is_active'] ? '0':'1'; ?>">
              <button class="btn btn-sm btn-outline-<?php echo $r['is_active'] ? 'warning' : 'success'; ?>" type="submit">
                <?php echo $r['is_active'] ? 'Deactivate' : 'Activate'; ?>
              </button>
            </form>
          </td>
        </tr>
      <?php endforeach; if (!$rows): ?>
        <tr><td colspan="6" class="text-center text-muted">No users found</td></tr>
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
