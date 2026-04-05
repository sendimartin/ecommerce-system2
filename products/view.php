<?php
session_start();
require_once '../php/functions.php';

$id = (int)$_GET['id'];
$product = getProduct($id);
if (!$product) {
    die("Product not found");
}

logPageView('product_view');

$reviews = getProductReviews($id);

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isLoggedIn()) {
    if (isset($_POST['add_review'])) {
        $rating = (int)$_POST['rating'];
        $comment = sanitize($_POST['comment']);
        addReview($id, $_SESSION['user_id'], $rating, $comment);
        $message = 'Review added successfully';
        $reviews = getProductReviews($id); // Refresh
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - Marketplace</title>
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
            <div class="product-detail">
                <img src="../images/<?php echo $product['image'] ?: 'placeholder.jpg'; ?>" alt="<?php echo $product['name']; ?>" style="max-width: 300px;">
                <h2><?php echo $product['name']; ?></h2>
                <p><?php echo $product['description']; ?></p>
                <p class="price">$<?php echo $product['price']; ?></p>
                <p>Category: <?php echo $product['category_name']; ?></p>
                <p>Seller: <?php echo $product['seller_name']; ?></p>
                <p>Stock: <?php echo $product['stock']; ?></p>
                <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn">Add to Cart</button>
            </div>

            <h3>Reviews</h3>
            <?php if ($message): ?>
                <div class="alert success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if (isLoggedIn()): ?>
                <form method="POST">
                    <div>
                        <label for="rating">Rating:</label>
                        <select id="rating" name="rating" required>
                            <option value="5">5 Stars</option>
                            <option value="4">4 Stars</option>
                            <option value="3">3 Stars</option>
                            <option value="2">2 Stars</option>
                            <option value="1">1 Star</option>
                        </select>
                    </div>
                    <div>
                        <label for="comment">Comment:</label>
                        <textarea id="comment" name="comment" required></textarea>
                    </div>
                    <button type="submit" name="add_review" class="btn">Add Review</button>
                </form>
            <?php else: ?>
                <p><a href="../user/login.php">Login</a> to add a review.</p>
            <?php endif; ?>

            <div class="reviews">
                <?php foreach ($reviews as $review): ?>
                    <div class="review">
                        <p><strong><?php echo $review['name']; ?></strong> - <?php echo $review['rating']; ?> stars</p>
                        <p><?php echo $review['comment']; ?></p>
                        <p><small><?php echo $review['created_at']; ?></small></p>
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