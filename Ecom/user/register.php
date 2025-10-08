<?php
require_once __DIR__ . '/../components/header.php';
if (user_logged_in()) { header('Location: ' . BASE_URL . '/user/orders.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!verify_csrf()) { $errors[] = 'Invalid CSRF token.'; }
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = (string)($_POST['password'] ?? '');
  $confirm = (string)($_POST['confirm'] ?? '');

  if ($name==='') $errors[] = 'Name is required.';
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
  if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
  if ($password !== $confirm) $errors[] = 'Passwords do not match.';

  if (!$errors) {
    try {
      $uid = user_register($name, $email, $password);
      user_login($email, $password);
      set_flash('success', 'Account created. Welcome!');
      header('Location: ' . BASE_URL . '/user/orders.php');
      exit;
    } catch (Throwable $e) {
      $errors[] = $e->getMessage();
    }
  }
}
?>
<h3 class="mb-3">Register</h3>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>' . h($er) . '</li>'; ?></ul></div><?php endif; ?>
<form method="post" class="vstack gap-3" autocomplete="off">
  <?php echo csrf_field(); ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Name</label>
      <input class="form-control" name="name" value="<?php echo h($_POST['name'] ?? ''); ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Email</label>
      <input type="email" class="form-control" name="email" value="<?php echo h($_POST['email'] ?? ''); ?>" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Password</label>
      <input type="password" class="form-control" name="password" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Confirm Password</label>
      <input type="password" class="form-control" name="confirm" required>
    </div>
  </div>
  <button class="btn btn-primary" type="submit">Create Account</button>
  <div class="small mt-2">Already have an account? <a href="<?php echo BASE_URL; ?>/user/login.php">Login</a></div>
</form>
<?php require_once __DIR__ . '/../components/footer.php'; ?>
