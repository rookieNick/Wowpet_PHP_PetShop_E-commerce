<?php

require_once(__DIR__ . '/../includes/database/cartDA.php');
require_once(__DIR__ . '/../includes/utilities/generateCartId.php');
require_once(__DIR__ . '/../includes/database/cartLineDA.php');
require_once(__DIR__ . '/../includes/utilities/generateCartLineId.php');

session_start();
$user = $_SESSION['user'] ?? null; // Get logged-in user details

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Initialize DA class
    $cartDA = new cartDA();
    $cartLineDA = new cartLineDA();

    // Retrieve form data
    $quantity = $_POST['quantity'] ?? null;
    $productId = $_POST['productID'] ?? null;
    $accountId = $user['id'] ?? null;
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $currentTime = date('Y-m-d H:i:s');

    // Input validation
    if (!$productId || !$quantity || $quantity <= 0) {
        echo "Invalid product or quantity.";
        exit();
    }




    if ($accountId) {
        // Logged-in user logic

        // Ensure the user has an active cart
        $existingCart = $cartDA->getCartByAccountId($accountId);

        //if user alr have cart
        if ($existingCart) {
            $updatedTime = date('Y-m-d H:i:s');

            $cartId = $existingCart['cart_id'];

            //check if cart have cartline of the respective product or not (check cartline got product or not)
            $cartline = $cartLineDA->getCartLineByCartIdAndProductId($cartId, $productId);

            //if already have cartline, update product qty
            if ($cartline) {
                $newQuantity = $cartline['product_qty'] + $quantity;

                $updatedCart = [
                    'CARTID' => $existingCart['cart_id'],
                    'ACCOUNTID' => $existingCart['account_id'],
                    'CREATEDTIME' => $existingCart['created_time'],
                    'UPDATEDTIME' => $updatedTime
                ];

                // update cart
                $cartDA->updateCart($updatedCart);

                $updatedCartLine = [
                    'CARTLINEID' => $cartline['cart_line_id'],
                    'CARTID' => $cartId,
                    'PRODUCTID' => $productId,
                    'PRODUCTQTY' => $newQuantity
                ];

                $cartLineDA->updateCartLine($updatedCartLine);
            }
            // no cart line yet, add cartline
            else {

                $updatedCart = [
                    'UPDATEDTIME' => $updatedTime
                ];

                // update cart
                $cartDA->updateCart($updatedCart);

                $newCartLine = [
                    'CARTLINEID' => generateCartLineId(),
                    'CARTID' => $cartId,
                    'PRODUCTID' => $productId,
                    'PRODUCTQTY' => $quantity
                ];
                $cartLineDA->addCartLine($newCartLine);
            }
        } else {
            // Create a new cart if none exists
            $cartId = generateCartId();
            $cartData = [
                'CARTID' => $cartId,
                'ACCOUNTID' => $accountId,
                'CREATEDTIME' => $currentTime,
                'UPDATEDTIME' => $currentTime
            ];

            // Add cart
            $cartDA->addCart($cartData);


            //if dont have cart, confirm no have cartline, so need add cartline (not update cartline) ---- this usually happens when a newly registered account not yet add to cart
            $cartLineId = generateCartLineId();
            $cartLine = [
                'CARTLINEID' => $cartLineId,
                'CARTID' => $cartId,
                'PRODUCTID' => $productId,
                'PRODUCTQTY' => $quantity
            ];

            $cartLineDA->addCartLine($cartLine);
        }


        header("Location: /views/product/productDetail.php?id=" . $productId . "&addtocart=1");
    } else {
        // if no account login


        header("Location: /views/auth/login.php");
    }
}
