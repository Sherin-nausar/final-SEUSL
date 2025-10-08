<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/functions.php';

// Redirect /admin to login if not authenticated; else to dashboard
if (admin_logged_in()) {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
} else {
    header('Location: ' . BASE_URL . '/admin/login.php');
}
exit;
