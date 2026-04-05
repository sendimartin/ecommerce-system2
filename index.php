<?php
session_start();
require_once 'php/functions.php';

if (!isLoggedIn()) {
    redirect('user/login.php');
}

logPageView('home');
$products = getProducts(12);
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ecommerce Marketplace</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="index.php">Marketplace</a></h1>
            <nav>
                <a href="products/index.php">Products</a>
                <a href="cart/index.php">Cart</a>
                <?php if (isLoggedIn()): ?>
                    <a href="user/profile.php">Profile</a>
                    <?php if (getCurrentUser()['role'] == 'seller'): ?>
                        <a href="seller/index.php">Seller Dashboard</a>
                    <?php endif; ?>
                    <?php if (getCurrentUser()['role'] == 'admin'): ?>
                        <a href="admin/index.php">Admin Panel</a>
                    <?php endif; ?>
                    <a href="user/logout.php">Logout</a>
                <?php else: ?>
                    <a href="user/login.php">Login</a>
                    <a href="user/register.php">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <h2>Welcome to Our Marketplace</h2>
                <p>Discover products from multiple vendors</p>
                <form method="GET" action="products/index.php" class="search-form">
                    <input type="text" name="search" placeholder="Search products..." required>
                    <button type="submit" class="btn">Search</button>
                </form>
            </div>
        </section>

        <section class="products">
            <div class="container">
                <h2>Featured Products</h2>
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <img src="images/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $product['name']; ?>">
                            <h3><?php echo $product['name']; ?></h3>
                            <p><?php echo substr($product['description'], 0, 100); ?>...</p>
                            <p class="price">$<?php echo $product['price']; ?></p>
                            <p>Seller: <?php echo $product['seller_name']; ?></p>
                            <a href="products/view.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>
                            <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn">Add to Cart</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Ecommerce Marketplace</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>