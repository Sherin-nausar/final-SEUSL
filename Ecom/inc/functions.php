<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/csrf.php';

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// Offers
function get_active_offers(int $limit = 5): array {
    $pdo = get_pdo();
    try {
        $stmt = $pdo->prepare("SELECT * FROM offers WHERE is_active = 1 AND (start_date IS NULL OR start_date <= CURDATE()) AND (end_date IS NULL OR end_date >= CURDATE()) ORDER BY created_at DESC LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

// Flash messaging
function set_flash(string $type, string $msg): void { $_SESSION['flash'][] = ['t' => $type, 'm' => $msg]; }
function get_flashes(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }

// Auth
function admin_logged_in(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void { if (!admin_logged_in()) { header('Location: ' . BASE_URL . '/admin/login.php'); exit; } }

function admin_login(string $username, string $password): bool {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT * FROM admin WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        return true;
    }
    return false;
}

function admin_logout(): void { unset($_SESSION['admin_id'], $_SESSION['admin_username']); }

// =====================
// User Auth (storefront)
// =====================
function user_logged_in(): bool { return !empty($_SESSION['user_id']); }
function require_user(): void { if (!user_logged_in()) { header('Location: ' . BASE_URL . '/user/login.php'); exit; } }

function user_login(string $email, string $password): bool {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if ($u && password_verify($password, $u['password_hash'])) {
        $_SESSION['user_id'] = (int)$u['id'];
        $_SESSION['user_name'] = $u['name'];
        $_SESSION['user_email'] = $u['email'];
        return true;
    }
    return false;
}

function user_register(string $name, string $email, string $password): int {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    if ($stmt->fetch()) { throw new Exception('Email already registered'); }
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?,?,?)');
    $ins->execute([$name, $email, $hash]);
    return (int)$pdo->lastInsertId();
}

function user_logout(): void { unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email']); }

// Products
function get_categories(): array {
    $pdo = get_pdo();
    try {
        // Prefer categories table if it exists
        $chk = $pdo->query("SHOW TABLES LIKE 'categories'")->fetchColumn();
        if ($chk) {
            $stmt = $pdo->query('SELECT name FROM categories ORDER BY name');
            $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);
            if ($rows) return $rows;
        }
    } catch (Throwable $e) {}
    // Fallback: distinct categories from products
    $stmt = $pdo->query('SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category <> "" ORDER BY category');
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function get_products(array $filters = [], string $sort = 'newest', int $limit = 0, int $offset = 0): array {
    $pdo = get_pdo();
    $where = [];
    $params = [];
    if (!empty($filters['category'])) { $where[] = 'category = ?'; $params[] = $filters['category']; }
    if (!empty($filters['q'])) { $where[] = '(name LIKE ? OR description LIKE ?)'; $params[] = '%' . $filters['q'] . '%'; $params[] = '%' . $filters['q'] . '%'; }
    if (!empty($filters['min'])) { $where[] = 'price >= ?'; $params[] = (float)$filters['min']; }
    if (!empty($filters['max'])) { $where[] = 'price <= ?'; $params[] = (float)$filters['max']; }
    $sql = 'SELECT * FROM products';
    if ($where) { $sql .= ' WHERE ' . implode(' AND ', $where); }
    $order = 'created_at DESC';
    if ($sort === 'price_asc') $order = 'price ASC';
    if ($sort === 'price_desc') $order = 'price DESC';
    $sql .= ' ORDER BY ' . $order;
    if ($limit > 0) { $sql .= ' LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset; }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function count_products(array $filters = []): int {
    $pdo = get_pdo();
    $where = [];
    $params = [];
    if (!empty($filters['category'])) { $where[] = 'category = ?'; $params[] = $filters['category']; }
    if (!empty($filters['q'])) { $where[] = '(name LIKE ? OR description LIKE ?)'; $params[] = '%' . $filters['q'] . '%'; $params[] = '%' . $filters['q'] . '%'; }
    if (!empty($filters['min'])) { $where[] = 'price >= ?'; $params[] = (float)$filters['min']; }
    if (!empty($filters['max'])) { $where[] = 'price <= ?'; $params[] = (float)$filters['max']; }
    $sql = 'SELECT COUNT(*) FROM products';
    if ($where) { $sql .= ' WHERE ' . implode(' AND ', $where); }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return (int)$stmt->fetchColumn();
}

function get_product(int $id): ?array {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $p = $stmt->fetch();
    return $p ?: null;
}

// Cart (session-based)
function cart_init(): void { if (!isset($_SESSION['cart'])) $_SESSION['cart'] = []; }
function cart_add(int $product_id, int $qty): void {
    cart_init();
    $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + max(1, $qty);
}
function cart_update(int $product_id, int $qty): void { cart_init(); if ($qty <= 0) unset($_SESSION['cart'][$product_id]); else $_SESSION['cart'][$product_id] = $qty; }
function cart_remove(int $product_id): void { cart_init(); unset($_SESSION['cart'][$product_id]); }
function cart_clear(): void { $_SESSION['cart'] = []; }

function cart_items(): array {
    cart_init();
    if (empty($_SESSION['cart'])) return [];
    $ids = array_keys($_SESSION['cart']);
    $in = implode(',', array_fill(0, count($ids), '?'));
    $pdo = get_pdo();
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
    $stmt->execute($ids);
    $items = [];
    foreach ($stmt->fetchAll() as $p) {
        $qty = $_SESSION['cart'][$p['id']];
        $subtotal = $qty * (float)$p['price'];
        $items[] = ['product' => $p, 'qty' => $qty, 'subtotal' => $subtotal];
    }
    return $items;
}

function cart_totals(): array {
    $items = cart_items();
    $total = 0.0;
    foreach ($items as $it) { $total += $it['subtotal']; }
    return ['items' => $items, 'total' => $total];
}

// File upload
function upload_image(array $file): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!isset($allowed[$mime])) return null;
    $ext = $allowed[$mime];
    $name = uniqid('img_', true) . '.' . $ext;
    $destDir = __DIR__ . '/../uploads/';
    if (!is_dir($destDir)) @mkdir($destDir, 0775, true);
    $dest = $destDir . $name;
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $name;
    }
    return null;
}

// Orders
function create_order(array $customer, array $cart): int {
    $pdo = get_pdo();
    $pdo->beginTransaction();
    try {
        $status = (isset($customer['payment_method']) && $customer['payment_method'] === 'card') ? 'paid' : 'pending';
        $userId = isset($customer['user_id']) ? (int)$customer['user_id'] : (user_logged_in() ? (int)$_SESSION['user_id'] : null);
        if ($userId) {
            $stmt = $pdo->prepare('INSERT INTO orders (user_id, customer_name, email, address, city, state, zip, payment_method, total_amount, status) VALUES (?,?,?,?,?,?,?,?,?,?)');
            $stmt->execute([
                $userId, $customer['name'], $customer['email'], $customer['address'], $customer['city'], $customer['state'], $customer['zip'], $customer['payment_method'], $cart['total'], $status
            ]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO orders (customer_name, email, address, city, state, zip, payment_method, total_amount, status) VALUES (?,?,?,?,?,?,?,?,?)');
            $stmt->execute([
                $customer['name'], $customer['email'], $customer['address'], $customer['city'], $customer['state'], $customer['zip'], $customer['payment_method'], $cart['total'], $status
            ]);
        }
        $order_id = (int)$pdo->lastInsertId();
        $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal) VALUES (?,?,?,?,?)');
        $stockStmt = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');
        foreach ($cart['items'] as $it) {
            $p = $it['product'];
            $qty = (int)$it['qty'];
            $price = (float)$p['price'];
            $sub = $qty * $price;
            $itemStmt->execute([$order_id, $p['id'], $qty, $price, $sub]);
            $stockStmt->execute([$qty, $p['id'], $qty]);
            if ($stockStmt->rowCount() === 0) { throw new Exception('Insufficient stock for ' . $p['name']); }
        }
        $pdo->commit();
        return $order_id;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function get_order(int $id): ?array {
    $pdo = get_pdo();
    $oStmt = $pdo->prepare('SELECT * FROM orders WHERE id = ?');
    $oStmt->execute([$id]);
    $order = $oStmt->fetch();
    if (!$order) return null;
    $iStmt = $pdo->prepare('SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE order_id = ?');
    $iStmt->execute([$id]);
    $order['items'] = $iStmt->fetchAll();
    return $order;
}

// Email utility disabled (no-op per requirement)
function send_mail(string $to, string $subject, string $html): bool { return true; }

// Admin confirm order -> sets confirmed_at (email disabled)
function confirm_order(int $order_id): void {
    $pdo = get_pdo();
    $order = get_order($order_id);
    if (!$order) { throw new Exception('Order not found'); }
    if (!empty($order['confirmed_at'])) { return; }
    $stmt = $pdo->prepare('UPDATE orders SET confirmed_at = NOW() WHERE id = ?');
    $stmt->execute([$order_id]);
}
