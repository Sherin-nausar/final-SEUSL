<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/functions.php';
require_admin();
// Determine active page for sidebar highlighting
$active = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin • <?php echo APP_NAME; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?php echo BASE_URL; ?>/public/assets/css/styles.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark navbar-expand-lg">
  <div class="container-fluid">
    <button class="btn btn-outline-light me-2" id="sidebarToggle" type="button" aria-label="Toggle sidebar"><i class="bi bi-list"></i></button>
    <a class="navbar-brand" href="<?php echo BASE_URL; ?>/admin/dashboard.php">Admin • <?php echo APP_NAME; ?></a>
    <div class="collapse navbar-collapse show">
      <ul class="navbar-nav me-auto"></ul>
      <span class="navbar-text me-3">Hello, <?php echo h($_SESSION['admin_username'] ?? ''); ?></span>
      <a class="btn btn-outline-light btn-sm" href="<?php echo BASE_URL; ?>/admin/logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="admin-layout d-flex">
  <aside id="sidebar" class="admin-sidebar bg-dark text-white">
    <div class="p-3 border-bottom border-secondary">
      <div class="fw-semibold small text-uppercase text-secondary">Navigation</div>
    </div>
    <nav class="nav flex-column p-2">
      <a class="nav-link text-white d-flex align-items-center gap-2<?php echo $active==='dashboard.php'?' active':''; ?>" href="<?php echo BASE_URL; ?>/admin/dashboard.php"><i class="bi bi-speedometer2"></i><span>Dashboard</span></a>
      <a class="nav-link text-white d-flex align-items-center gap-2<?php echo $active==='products.php'?' active':''; ?>" href="<?php echo BASE_URL; ?>/admin/products.php"><i class="bi bi-box-seam"></i><span>Products</span></a>
      <a class="nav-link text-white d-flex align-items-center gap-2<?php echo $active==='categories.php'?' active':''; ?>" href="<?php echo BASE_URL; ?>/admin/categories.php"><i class="bi bi-tags"></i><span>Categories</span></a>
      <a class="nav-link text-white d-flex align-items-center gap-2<?php echo $active==='orders.php' || $active==='order_view.php' ?' active':''; ?>" href="<?php echo BASE_URL; ?>/admin/orders.php"><i class="bi bi-receipt"></i><span>Orders</span></a>
      
      <div class="dropdown">
        <a class="nav-link text-white d-flex align-items-center gap-2 dropdown-toggle<?php echo strpos($active, 'payments/') !== false ? ' active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-credit-card"></i><span>Payments</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark">
          <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/admin/payments/record_payment.php"><i class="bi bi-plus-circle me-2"></i>Record Payment</a></li>
          <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>/admin/payments/history.php"><i class="bi bi-clock-history me-2"></i>Payment History</a></li>
        </ul>
      </div>
      
      <a class="nav-link text-white d-flex align-items-center gap-2<?php echo $active==='users.php'?' active':''; ?>" href="<?php echo BASE_URL; ?>/admin/users.php"><i class="bi bi-people"></i><span>Users</span></a>
      <a class="nav-link text-white d-flex align-items-center gap-2<?php echo in_array($active,['offers.php','offer_form.php'])?' active':''; ?>" href="<?php echo BASE_URL; ?>/admin/offers.php"><i class="bi bi-percent"></i><span>Offers</span></a>
      <a class="nav-link text-white d-flex align-items-center gap-2<?php echo $active==='reports.php'?' active':''; ?>" href="<?php echo BASE_URL; ?>/admin/reports.php"><i class="bi bi-graph-up"></i><span>Reports</span></a>
    </nav>
  </aside>

  <main class="admin-main flex-grow-1 p-4">
<?php include __DIR__ . '/../components/alerts.php'; ?>
