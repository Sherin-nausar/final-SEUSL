<?php
require_once __DIR__ . '/_header.php';
$pdo = get_pdo();

$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$per = 10; $off = ($page-1)*$per;

$where = 'WHERE 1';
$params = [];
if ($q !== '') {
  $where .= ' AND (title LIKE ? OR description LIKE ?)';
  $like = "%$q%"; $params[] = $like; $params[] = $like;
}

$count = $pdo->prepare("SELECT COUNT(*) FROM offers $where");
$count->execute($params);
$total = (int)$count->fetchColumn();
$pages = max(1, (int)ceil($total / $per));

$stmt = $pdo->prepare("SELECT * FROM offers $where ORDER BY id ASC LIMIT $per OFFSET $off");
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="m-0">Offers</h4>
  <div>
    <form class="d-inline-flex me-2" method="get">
      <input class="form-control me-2" name="q" placeholder="Search title/description" value="<?php echo h($q); ?>">
      <button class="btn btn-outline-secondary">Search</button>
    </form>
    <a class="btn btn-primary" href="<?php echo BASE_URL; ?>/admin/offer_form.php">New Offer</a>
  </div>
</div>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>ID</th><th>Title</th><th>Active</th><th>Schedule</th><th>Image</th><th class="text-end">Actions</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td>#<?php echo (int)$r['id']; ?></td>
          <td><?php echo h($r['title']); ?></td>
          <td><?php echo $r['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'; ?></td>
          <td>
            <?php echo h($r['start_date'] ?: '—'); ?> → <?php echo h($r['end_date'] ?: '—'); ?>
          </td>
          <td>
            <?php if (!empty($r['image'])): ?>
              <img src="<?php echo BASE_URL; ?>/uploads/<?php echo h($r['image']); ?>" alt="" style="height:38px;">
            <?php else: ?>—<?php endif; ?>
          </td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-primary" href="<?php echo BASE_URL; ?>/admin/offer_form.php?id=<?php echo (int)$r['id']; ?>">Edit</a>
            <form class="d-inline" method="post" action="<?php echo BASE_URL; ?>/admin/offer_toggle.php">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
              <input type="hidden" name="active" value="<?php echo $r['is_active'] ? '0' : '1'; ?>">
              <button class="btn btn-sm btn-outline-<?php echo $r['is_active'] ? 'warning' : 'success'; ?>" type="submit"><?php echo $r['is_active'] ? 'Deactivate' : 'Activate'; ?></button>
            </form>
            <form class="d-inline" method="post" action="<?php echo BASE_URL; ?>/admin/offer_delete.php" onsubmit="return confirm('Delete this offer?');">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
              <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; if (!$rows): ?>
        <tr><td colspan="6" class="text-center text-muted">No offers found</td></tr>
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
