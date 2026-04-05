<?php
require_once 'config.php';

// Function to hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Function to verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to get current user
function getCurrentUser() {
    global $pdo;
    if (!isLoggedIn()) return null;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Function to redirect
function redirect($url) {
    header("Location: $url");
    exit;
}

// Function to sanitize input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Function to get products
function getProducts($limit = 10) {
    global $pdo;
    $stmt = $pdo->query("SELECT p.*, u.name as seller_name, c.name as category_name FROM products p JOIN users u ON p.seller_id = u.id JOIN categories c ON p.category_id = c.id WHERE p.status = 'approved' LIMIT $limit");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to get product by id
function getProduct($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT p.*, u.name as seller_name, c.name as category_name FROM products p JOIN users u ON p.seller_id = u.id JOIN categories c ON p.category_id = c.id WHERE p.id = ? AND p.status = 'approved'");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Function to add to cart (session based)
function addToCart($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

// Function to get cart
function getCart() {
    global $pdo;
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) return [];
    $ids = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($products as &$product) {
        $product['quantity'] = $_SESSION['cart'][$product['id']];
    }
    return $products;
}

// Function to calculate cart total
function getCartTotal() {
    $cart = getCart();
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

// Function to place order
function placeOrder($user_id, $cart) {
    global $pdo;
    $total = getCartTotal();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
        $stmt->execute([$user_id, $total]);
        $order_id = $pdo->lastInsertId();
        foreach ($cart as $item) {
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            // Update stock
            $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stmt->execute([$item['quantity'], $item['id']]);
        }
        $pdo->commit();
        return $order_id;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

// Function to get orders for user
function getUserOrders($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to get reviews for product
function getProductReviews($product_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT r.*, u.name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC");
    $stmt->execute([$product_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to add review
function addReview($product_id, $user_id, $rating, $comment) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$product_id, $user_id, $rating, $comment]);
}

// Function to get promotions
function getPromotions() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM promotions WHERE valid_until >= CURDATE()");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to apply promotion
function applyPromotion($code, $total) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM promotions WHERE code = ? AND valid_until >= CURDATE()");
    $stmt->execute([$code]);
    $promo = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($promo) {
        $discount = $total * ($promo['discount_percent'] / 100);
        return $total - $discount;
    }
    return $total;
}

// Function to send notification
function sendNotification($user_id, $message) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
    $stmt->execute([$user_id, $message]);
}

// Function to get notifications
function getNotifications($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to log analytics
function logPageView($page) {
    global $pdo;
    $date = date('Y-m-d');
    $stmt = $pdo->prepare("INSERT INTO analytics (page, views, date) VALUES (?, 1, ?) ON DUPLICATE KEY UPDATE views = views + 1");
    $stmt->execute([$page, $date]);
}

// Function to get analytics
function getAnalytics() {
    global $pdo;
    $stmt = $pdo->query("SELECT page, SUM(views) as total_views FROM analytics GROUP BY page ORDER BY total_views DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>