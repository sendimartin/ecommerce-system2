<?php
session_start();
require_once '../php/functions.php';

if (!isLoggedIn()) {
    redirect('../user/login.php');
}

$order_id = (int)$_GET['order_id'];
$user_id = $_SESSION['user_id'];

// Verify order belongs to user
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Order not found");
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Simulate payment
    $stmt = $pdo->prepare("UPDATE orders SET payment_status = 'paid', status = 'paid' WHERE id = ?");
    $stmt->execute([$order_id]);
    sendNotification($user_id, 'Payment successful for order #' . $order_id);
    $message = 'Payment successful! <a href="../user/profile.php">View orders</a>';
}

$total = $order['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Marketplace</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="../index.php">Marketplace</a></h1>
            <nav>
                <a href="../products/index.php">Products</a>
                <a href="../cart/index.php">Cart</a>
                <a href="../user/profile.php">Profile</a>
                <a href="../user/logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <h2>Payment for Order #<?php echo $order_id; ?></h2>
            <?php if ($message): ?>
                <div class="alert success"><?php echo $message; ?></div>
            <?php else: ?>
                <p>Total: $<?php echo $total; ?></p>
                <form method="POST">
                    <div>
                        <label for="card_number">Card Number:</label>
                        <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" required>
                    </div>
                    <div>
                        <label for="expiry">Expiry (MM/YY):</label>
                        <input type="text" id="expiry" name="expiry" placeholder="12/25" required>
                    </div>
                    <div>
                        <label for="cvv">CVV:</label>
                        <input type="text" id="cvv" name="cvv" placeholder="123" required>
                    </div>
                    <button type="submit" class="btn">Pay Now</button>
                </form>
                <p><em>Note: This is a demo. No real payment is processed.</em></p>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Ecommerce Marketplace</p>
        </div>
    </footer>
</body>
</html>