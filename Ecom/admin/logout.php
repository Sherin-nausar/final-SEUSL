<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/functions.php';
admin_logout();
set_flash('success', 'Logged out successfully.');
header('Location: ' . BASE_URL . '/admin/login.php');
exit;
