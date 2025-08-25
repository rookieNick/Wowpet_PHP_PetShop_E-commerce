<?php
require_once(__DIR__ . '/../includes/database/cartDA.php');
require_once(__DIR__ . '/../includes/database/productDA.php');
require_once(__DIR__ . '/../includes/database/cartLineDA.php'); // Include CartLineDA

session_start();
$user = $_SESSION['user'] ?? [];
$cartlineId = $_POST['cartlineId'] ?? ''; // Get the cart line ID from the POST data

if ($user && $cartlineId) {
    $accountId = $user['id'];
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $currentTime = date('Y-m-d H:i:s');

    // Create instances of the necessary DA classes
    $cartDA = new CartDA();
    $cartLineDA = new CartLineDA();
    $productDA = new ProductDA();

    // Fetch the cart line by its ID
    $cartline = $cartLineDA->getCartLineById($cartlineId);

    if ($cartline) {
        $newQuantity = $cartline['product_qty'];

        // Check if the new quantity would be less than 1
        if ($newQuantity > 1) {
            $newQuantity--;

            $updatedCart = [
                'CARTID' => $cartline['cart_id'],
                'ACCOUNTID' => $accountId,
                'CREATEDTIME' => $cartline['created_time'],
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
            exit;
        } else {
            $_SESSION['message'] = "Quantity cannot be reduced below 1.";
            header('Location: /views/cart/cart.php?error=1'); // Redirect with an error message
            exit;
        }
    } else {
        $_SESSION['message'] = "Cart line not found.";
        header('Location: /views/cart/cart.php?error=1'); // Redirect with an error message
        exit;
    }
} else {
    $_SESSION['message'] = "You need to log in to update the cart.";
    header('Location: /views/cart/cart.php?error=1'); // Redirect with an error message
    exit;
}
