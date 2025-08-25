<?php
session_start();
require_once(__DIR__ . '/../includes/database/userDA.php');
require_once(__DIR__ . '/../includes/database/orderDA.php');
require_once(__DIR__ . '/../includes/database/productDA.php');
require_once(__DIR__ . '/../includes/database/orderLineDA.php');
require_once(__DIR__ . '/../includes/database/cartLineDA.php');
require_once(__DIR__ . '/../includes/database/cartDA.php'); // Include cartDA
require_once(__DIR__ . '/../includes/utilities/generateOrderLineId.php');
$userDA = new userDA();
$productDA = new productDA();
$orderDA = new OrderDA(); // Initialize OrderDA
$orderLineDA = new OrderLineDA(); // Initialize OrderLineDA
$cartDA = new CartDA(); // Initialize CartDA
$cartlineDA = new cartLineDA(); // Initialize CartDA
$user = $_SESSION['user'] ?? [];
$cartlineId = $_POST['cartlineId'] ?? '';

if (isset($_POST['makeOrderBtn'])) {
    // Validate that the user session contains required keys
    $accountId = $user['id'] ?? null;
    $shippingAddress = $user['address'] ?? null;

    if (empty($accountId) || empty($shippingAddress)) {
        echo 'User information is missing. Please log in or provide a valid account.';
        exit;
    }

    // Validate form inputs
    $selectedCartLineID = $_POST['selectedCartLineID'] ?? [];

    if (empty($selectedCartLineID)) {
        echo 'No items selected.';
        exit;
    }

    // Prepare order details
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $orderDate = date('d-m-Y H:i:s'); // Current date and time in required format
    $completionDate = null;          // Set as null initially
    $status = 'UNPAID';             // Default order status

    // Generate a unique order ID for the entire order

    $totalAmount = 0; // To calculate the total order amount

    foreach ($selectedCartLineID as $cartlineID) {
        $cartline = $cartlineDA->getCartLineById($cartlineID);
        $product = $productDA->getProductById($cartline['product_id']);

        $totalAmount += $product['UNITPRICE'] * $cartline['product_qty'];
    }

    // Create the main order
    $order = [
        'SHIPPINGADDRESS' => htmlspecialchars($shippingAddress),
        'STATUS' => $status,
        'ACCOUNTID' => $accountId,
        'ORDERDATE' => $orderDate,
        'COMPLETIONDATE' => $completionDate,
        'TOTALAMOUNT' => $totalAmount,
    ];

    $orderId = $orderDA->addOrder($order);

    if ($orderId) {
        echo "Order placed successfully with Order ID: $orderId<br>";

        // Add order lines for each selected product
        foreach ($selectedCartLineID as $cartlineID) {
            $cartline = $cartlineDA->getCartLineById($cartlineID);
            $product = $productDA->getProductById($cartline['product_id']);


            $orderLine = [
                'ORDERLINEID' => generateOrderLineId(), // Generate unique order line ID
                'ORDERID' => $orderId,
                'PRODUCTID' => $cartline['product_id'],
                'PRODUCTQTY' => $cartline['product_qty'],
                'SUBTOTAL' => $product['UNITPRICE'] * $cartline['product_qty'],
            ];

            $orderLineId = $orderLineDA->addOrderLine($orderLine);
            if ($orderLineId) {
                echo "<br>Order line added successfully with ID: $orderLineId<br>";
            } else {
                echo "<br>Failed to add order line for Product ID: $productId<br>";
            }
            // delete cartline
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
                        $cartlineDA->removeCartLine($cartLine);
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
        }



        // Redirect to the order details page
        header("Location: /views/order/orderDetails.php?orderId=$orderId");

        
    } else {
        echo "Failed to place the order.";
    }
}
