// JavaScript for ecommerce

function addToCart(productId) {
    // Redirect to add to cart
    window.location.href = '../cart/add.php?id=' + productId;
}

function removeFromCart(productId) {
    // Redirect to remove
    window.location.href = '../cart/remove.php?id=' + productId;
}