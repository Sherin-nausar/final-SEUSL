<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/functions.php';

if (admin_logged_in()) { header('Location: ' . BASE_URL . '/admin/dashboard.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) { $errors[] = 'Invalid CSRF token.'; }
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username === '' || $password === '') { $errors[] = 'Username and password are required.'; }
    if (!$errors) {
        if (admin_login($username, $password)) {
            header('Location: ' . BASE_URL . '/admin/dashboard.php');
            exit;
        } else {
            $errors[] = 'Invalid credentials.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login • <?php echo APP_NAME; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow-sm">
          <div class="card-body p-4">
            <h4 class="mb-3">Admin Login</h4>
            <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er) echo '<li>' . h($er) . '</li>'; ?></ul></div><?php endif; ?>
            <form method="post" class="vstack gap-3">
              <?php echo csrf_field(); ?>
              <div>
                <label class="form-label">Username</label>
                <input class="form-control" name="username" required>
              </div>
              <div>
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" required>
              </div>
              <button class="btn btn-primary" type="submit">Login</button>
              <a href="<?php echo BASE_URL; ?>/index.php" class="small">Back to store</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
