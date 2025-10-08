<?php
// TEMPORARY utility to (re)create admin user with password 'admin123'
// SECURITY: require a secret key in the URL: ?key=changeme123
// After use, DELETE this file.

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../inc/db.php';

$requiredKey = 'changeme123'; // change this before running if you want
$key = $_GET['key'] ?? '';
if ($key !== $requiredKey) {
    http_response_code(403);
    echo 'Forbidden. Provide correct ?key=...';
    exit;
}

try {
    $pdo = get_pdo();
    $username = 'admin';
    $password = 'admin123';
    $hash = password_hash($password, PASSWORD_BCRYPT);

    // upsert admin
    $stmt = $pdo->prepare('SELECT id FROM admin WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $row = $stmt->fetch();
    if ($row) {
        $upd = $pdo->prepare('UPDATE admin SET password_hash = ? WHERE id = ?');
        $upd->execute([$hash, (int)$row['id']]);
        echo 'Updated existing admin password to admin123';
    } else {
        $ins = $pdo->prepare('INSERT INTO admin (username, password_hash) VALUES (?, ?)');
        $ins->execute([$username, $hash]);
        echo 'Created admin user with password admin123';
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Error: ' . $e->getMessage();
}
