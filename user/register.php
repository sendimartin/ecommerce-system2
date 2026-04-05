<?php
session_start();
require_once '../php/functions.php';

if (isLoggedIn()) {
    redirect('../index.php');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $password = hashPassword($_POST['password']);
    $role = sanitize($_POST['role']); // Allow buyer or seller

    if (!in_array($role, ['buyer', 'seller'])) {
        $role = 'buyer';
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, address, password, role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $address, $password, $role]);
        $message = 'Registration successful. <a href="login.php">Login here</a>';
    } catch (PDOException $e) {
        $message = 'Email already exists or error occurred.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Marketplace</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="../index.php">Marketplace</a></h1>
            <nav>
                <a href="../products/index.php">Products</a>
                <a href="../cart/index.php">Cart</a>
                <a href="login.php">Login</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <h2>Register</h2>
            <?php if ($message): ?>
                <div class="alert success"><?php echo $message; ?></div>
            <?php endif; ?>
            <p>Already have an account? <a href="login.php">Login here</a></p>
            <form method="POST">
                <div>
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div>
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div>
                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone" required>
                </div>
                <div>
                    <label for="address">Address:</label>
                    <textarea id="address" name="address" required></textarea>
                </div>
                <div>
                    <label for="role">Register as:</label>
                    <select id="role" name="role" required>
                        <option value="buyer">Buyer</option>
                        <option value="seller">Seller</option>
                    </select>
                </div>
                <div>
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn">Register</button>
            </form>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Ecommerce Marketplace</p>
        </div>
    </footer>
</body>
</html>