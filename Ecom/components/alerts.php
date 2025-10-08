<?php
$flashes = get_flashes();
if (!empty($flashes)):
?>
  <div class="mb-3">
    <?php foreach ($flashes as $f): ?>
      <div class="alert alert-<?php echo h($f['t']); ?> alert-dismissible fade show" role="alert">
        <?php echo h($f['m']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
