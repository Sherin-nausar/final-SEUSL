<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/functions.php';
user_logout();
set_flash('success', 'You have been logged out.');
header('Location: ' . BASE_URL . '/');
exit;
