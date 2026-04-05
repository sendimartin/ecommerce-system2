<?php
session_start();
require_once '../php/functions.php';

if (!isLoggedIn()) {
    redirect('../user/login.php');
}

$cart = getCart();
$total = getCartTotal();

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['quantity'] as $id => $qty) {
            if ($qty > 0) {
                $_SESSION['cart'][$id] = (int)$qty;
            } else {
                unset($_SESSION['cart'][$id]);
            }
        }
        $cart = getCart();
        $total = getCartTotal();
        $message = 'Cart updated';
    } elseif (isset($_POST['checkout'])) {
        $user_id = $_SESSION['user_id'];
        $order_id = placeOrder($user_id, $cart);
        if ($order_id) {
            unset($_SESSION['cart']);
            $message = 'Order placed. Proceed to payment.';
            redirect('payment.php?order_id=' . $order_id);
        } else {
            $message = 'Error placing order';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - Marketplace</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="../index.php">Marketplace</a></h1>
            <nav>
                <a href="../products/index.php">Products</a>
                <a href="index.php">Cart</a>
                <a href="../user/profile.php">Profile</a>
                <a href="../user/logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <h2>Shopping Cart</h2>
            <?php if ($message): ?>
                <div class="alert success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if (empty($cart)): ?>
                <p>Your cart is empty. <a href="../products/index.php">Shop now</a></p>
            <?php else: ?>
                <form method="POST">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart as $item): ?>
                                <tr>
                                    <td><?php echo $item['name']; ?></td>
                                    <td>$<?php echo $item['price']; ?></td>
                                    <td><input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="0"></td>
                                    <td>$<?php echo $item['price'] * $item['quantity']; ?></td>
                                    <td><button type="button" onclick="removeFromCart(<?php echo $item['id']; ?>)">Remove</button></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p><strong>Total: $<?php echo $total; ?></strong></p>
                    <button type="submit" name="update_cart" class="btn">Update Cart</button>
                    <button type="submit" name="checkout" class="btn">Checkout</button>
                </form>
            <?php endif; ?>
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