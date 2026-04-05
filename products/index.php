<?php
session_start();
require_once '../php/functions.php';
logPageView('products');

$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$query = "SELECT p.*, u.name as seller_name, c.name as category_name FROM products p JOIN users u ON p.seller_id = u.id JOIN categories c ON p.category_id = c.id WHERE 1";
$params = [];

if ($search) {
    $query .= " AND p.name LIKE ?";
    $params[] = "%$search%";
}

if ($category) {
    $query .= " AND p.category_id = ?";
    $params[] = $category;
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories for filter
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Marketplace</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="../index.php">Marketplace</a></h1>
            <nav>
                <a href="index.php">Products</a>
                <a href="../cart/index.php">Cart</a>
                <?php if (isLoggedIn()): ?>
                    <a href="../user/profile.php">Profile</a>
                    <a href="../user/logout.php">Logout</a>
                <?php else: ?>
                    <a href="../user/login.php">Login</a>
                    <a href="../user/register.php">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <h2>Products</h2>
            <form method="GET" class="search-form">
                <input type="text" name="search" placeholder="Search products..." value="<?php echo $search; ?>">
                <select name="category">
                    <option value="0">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $category == $cat['id'] ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn">Search</button>
            </form>

            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <img src="../images/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $product['name']; ?>">
                        <h3><?php echo $product['name']; ?></h3>
                        <p><?php echo substr($product['description'], 0, 100); ?>...</p>
                        <p class="price">$<?php echo $product['price']; ?></p>
                        <p>Seller: <?php echo $product['seller_name']; ?></p>
                        <a href="view.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>
                        <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn">Add to Cart</button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Ecommerce Marketplace</p>
        </div>
    </footer>

    <script src="../js/script.js"></script>
</body>
</html>