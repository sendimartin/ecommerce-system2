<?php
session_start();
require_once '../php/functions.php';

if (!isLoggedIn() || getCurrentUser()['role'] != 'admin') {
    redirect('../user/login.php');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = (int)$_POST['product_id'];
    $action = $_POST['action'];

    $status = $action == 'approve' ? 'approved' : 'rejected';
    $stmt = $pdo->prepare("UPDATE products SET status = ? WHERE id = ?");
    $stmt->execute([$status, $product_id]);

    $message = 'Product ' . $status . '.';

    // Notify seller
    $stmt = $pdo->prepare("SELECT seller_id FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $seller_id = $stmt->fetchColumn();
    sendNotification($seller_id, 'Your product has been ' . $status . '.');
}

// Get pending products
$stmt = $pdo->query("SELECT p.*, u.name as seller_name, c.name as category_name FROM products p JOIN users u ON p.seller_id = u.id JOIN categories c ON p.category_id = c.id WHERE p.status = 'pending'");
$pending_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all products for overview
$stmt = $pdo->query("SELECT p.*, u.name as seller_name, c.name as category_name FROM products p JOIN users u ON p.seller_id = u.id JOIN categories c ON p.category_id = c.id");
$all_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get analytics
$analytics = getAnalytics();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Marketplace</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="../index.php">Marketplace</a></h1>
            <nav>
                <a href="index.php">Admin Panel</a>
                <a href="../user/logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <h2>Admin Panel</h2>
            <?php if ($message): ?>
                <div class="alert success"><?php echo $message; ?></div>
            <?php endif; ?>

            <h3>Pending Products for Approval</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Seller</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pending_products as $product): ?>
                        <tr>
                            <td><?php echo $product['name']; ?></td>
                            <td><?php echo $product['seller_name']; ?></td>
                            <td><?php echo $product['category_name']; ?></td>
                            <td>$<?php echo $product['price']; ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" name="action" value="approve" class="btn">Approve</button>
                                    <button type="submit" name="action" value="reject" class="btn">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h3>All Products</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Seller</th>
                        <th>Status</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_products as $product): ?>
                        <tr>
                            <td><?php echo $product['name']; ?></td>
                            <td><?php echo $product['seller_name']; ?></td>
                            <td><?php echo $product['status']; ?></td>
                            <td>$<?php echo $product['price']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <h3>Analytics</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Page</th>
                        <th>Views</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($analytics as $row): ?>
                        <tr>
                            <td><?php echo $row['page']; ?></td>
                            <td><?php echo $row['total_views']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Ecommerce Marketplace</p>
        </div>
    </footer>
</body>
</html>