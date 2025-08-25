<?php
require_once(__DIR__ . '/../includes/database/cartDA.php');
require_once(__DIR__ . '/../includes/database/productDA.php');
require_once(__DIR__ . '/../includes/database/cartLineDA.php');

session_start();
$user = $_SESSION['user'] ?? [];
$cartlineId = $_POST['cartlineId'] ?? ''; // Get the product ID from the POST data

if ($user && $cartlineId) {
    $accountId = $user['id'];
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $currentTime = date('Y-m-d H:i:s');

    // Create instances of the necessary DA classes
    $cartDA = new CartDA();
    $cartLineDA = new CartLineDA(); // Instance for updating cart lines
    $productDA = new ProductDA();  // Instance to fetch product stock

    // Fetch cart line and product details
    $cartline = $cartLineDA->getCartLineById($cartlineId);

    if ($cartline) {
        $productId = $cartline['product_id'];
        $cart = $cartDA->getCartById($cartline['cart_id']);

        // Fetch the product stock
        $product = $productDA->getProductById($productId);
        $availableStock = $product['STOCKQTY']; // Assume 'stock' holds the available stock count

        $newQuantity = $cartline['product_qty'] + 1;

        // Check if the new quantity exceeds the available stock
        if ($newQuantity <= $availableStock) {
            $updatedCart = [
                'CARTID' => $cart['cart_id'],
                'ACCOUNTID' => $cart['account_id'],
                'CREATEDTIME' => $cart['created_time'],
                'UPDATEDTIME' => $currentTime
            ];

            // Update cart
            $cartDA->updateCart($updatedCart);

            $updatedCartLine = [
                'CARTLINEID' => $cartline['cart_line_id'],
                'CARTID' => $cartline['cart_id'],
                'PRODUCTID' => $cartline['product_id'],
                'PRODUCTQTY' => $newQuantity
            ];

            $cartLineDA->updateCartLine($updatedCartLine);

            header('Location: /views/cart/cart.php?success=1'); // Redirect to the cart page
        } else {
            $_SESSION['message'] = "Cannot add more than the available stock.";
            header('Location: /views/cart/cart.php?error=1'); // Redirect to cart with error
        }
    }
} else {
    $_SESSION['message'] = "You need to log in to update the cart.";
    header('Location: /views/cart/cart.php'); // Redirect to the cart page
}
