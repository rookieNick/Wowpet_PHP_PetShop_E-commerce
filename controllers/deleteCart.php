<?php
require_once(__DIR__ . '/../includes/database/cartDA.php');
require_once(__DIR__ . '/../includes/database/cartLineDA.php'); // Include CartLineDA

session_start();

// Get user information from the session
$user = $_SESSION['user'] ?? [];
$cartlineId = $_POST['cartlineId'] ?? ''; 

if (!empty($user) && !empty($cartlineId)) {
    // Create instances of the necessary DA classes
    $cartDA = new CartDA();
    $cartLineDA = new CartLineDA();

    // Fetch the cart line by its ID
    $cartline = $cartLineDA->getCartLineById($cartlineId);

    if ($cartline) {
        // Fetch the cart by the cart_id in the cartline
        $cart = $cartDA->getCartById($cartline['cart_id']);

        if ($cart) {
            // Prepare cart line details for removal
            $cartLine = [
                'CARTLINEID' => $cartline['cart_line_id'],
                'CARTID' => $cartline['cart_id'],
                'PRODUCTID' => $cartline['product_id']
            ];

            // Remove the associated cart line in CartLineDA
            try {
                $cartLineDA->removeCartLine($cartLine);
                $_SESSION['message'] = "Cart line removed successfully.";
            } catch (Exception $e) {
                $_SESSION['message'] = "Error removing cart line: " . $e->getMessage();
            }
        } else {
            $_SESSION['message'] = "Cart not found.";
        }
    } else {
        $_SESSION['message'] = "Cart line not found.";
    }
} else {
    $_SESSION['message'] = "Invalid request.";
}

// Redirect to the cart page
header('Location: /views/cart/cart.php');
exit;
