<?php
require_once __DIR__ . '/../components/header.php';
if (user_logged_in()) { header('Location: ' . BASE_URL . '/user/orders.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verify_csrf()) { $errors[] = 'Invalid CSRF token.'; }
  $email = trim($_POST['email'] ?? '');
  $password = (string)($_POST['password'] ?? '');
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
  if ($password === '') $errors[] = 'Password is required.';
  if (!$errors) {
    if (user_login($email, $password)) {
      set_flash('success', 'Welcome back!');
      header('Location: ' . BASE_URL . '/user/orders.php');
      exit;
    } else {
      $errors[] = 'Invalid email or password.';
    }
  }
}
?>
<h3 class="mb-3">Login</h3>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>' . h($er) . '</li>'; ?></ul></div><?php endif; ?>
<form method="post" class="vstack gap-3" autocomplete="off">
  <?php echo csrf_field(); ?>
  <div>
    <label class="form-label">Email</label>
    <input type="email" class="form-control" name="email" required>
  </div>
  <div>
    <label class="form-label">Password</label>
    <input type="password" class="form-control" name="password" required>
  </div>
  <button class="btn btn-primary" type="submit">Login</button>
  <div class="small mt-2">Don't have an account? <a href="<?php echo BASE_URL; ?>/user/register.php">Register</a></div>
</form>
<?php require_once __DIR__ . '/../components/footer.php'; ?>
