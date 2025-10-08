<?php
?>
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?php echo BASE_URL; ?>/index.php"><?php echo APP_NAME; ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample" aria-controls="navbarsExample" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarsExample">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/product_list.php">Shop</a></li>
        <?php if (user_logged_in()): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>/user/orders.php">My Orders</a></li>
        <?php endif; ?>
      </ul>
      <form class="d-flex" role="search" method="get" action="<?php echo BASE_URL; ?>/product_list.php">
        <input class="form-control me-2" type="search" name="q" placeholder="Search products..." aria-label="Search" value="<?php echo h($_GET['q'] ?? ''); ?>">
        <button class="btn btn-outline-primary" type="submit">Search</button>
      </form>
      <a class="btn btn-primary ms-3" href="<?php echo BASE_URL; ?>/cart.php">Cart
        <?php $count = array_sum($_SESSION['cart'] ?? []); if ($count): ?>
          <span class="badge bg-light text-dark ms-1"><?php echo (int)$count; ?></span>
        <?php endif; ?>
      </a>
      <?php if (!user_logged_in()): ?>
        <a class="btn btn-outline-secondary ms-2" href="<?php echo BASE_URL; ?>/user/login.php">Login</a>
        <a class="btn btn-outline-primary ms-2" href="<?php echo BASE_URL; ?>/user/register.php">Register</a>
      <?php else: ?>
        <span class="ms-3 text-muted small">Hi, <?php echo h($_SESSION['user_name']); ?></span>
        <a class="btn btn-outline-secondary ms-2" href="<?php echo BASE_URL; ?>/user/logout.php">Logout</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
