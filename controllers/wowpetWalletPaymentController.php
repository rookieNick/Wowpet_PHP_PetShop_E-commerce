<?php
require_once(__DIR__ . '/../includes/database/userDA.php');
require_once(__DIR__ . '/../includes/database/orderDA.php');
require_once(__DIR__ . '/../includes/database/orderlineDA.php');
require_once(__DIR__ . '/../includes/database/productDA.php');
require_once(__DIR__ . '/../includes/database/promotionDA.php');

require_once(__DIR__ . '/../includes/database/vouchersDA.php');
require_once(__DIR__ . '/../includes/database/userVoucherDA.php');
session_start();
date_default_timezone_set('Asia/Kuala_Lumpur');
$cartlineId = $_POST['cartlineId'] ?? '';
$cartId = $_POST['cartId'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userDA = new userDA();
    $productDA = new productDA();
    $orderDA = new OrderDA(); // Initialize OrderDA
    $orderLineDA = new OrderLineDA(); // Initialize OrderLineDA

    $promoDA = new PromotionDA();
    $userVoucherDA = new UserVoucherDA();
    $voucherDA = new VoucherDA();

    $user = $_SESSION['user'];


    $orderID = $_POST['orderID'] ?? '';
    $voucherID = $_POST['voucherID'] ?? '';
    $order = $orderDA->getOrdersByOrderId($orderID);
    $orderlines = $orderLineDA->getOrderLineByOrderId($orderID);

    $order['STATUS'] = "PAID";
    $order['COMPLETIONDATE'] = date('Y-m-d H:i:s');


    // update user wallet
    $wallet = $user['wallet'];
    $memberPoint = $user['memberPoint'] ?? 0;
    $amountToPay = 0;

    foreach ($orderlines as $orderline) {
        $product = $productDA->getProductById($orderline['PRODUCTID']);
        $amountToPay += $product['UNITPRICE'] * $orderline['PRODUCTQTY'];
    }


    $shippingFee = 25.0; // Fixed shipping fee
    $sstRate = 0.06; // SST rate



    // calculate promotion

    $todayDate = date('Y-m-d');  //today date
    $promo = $promoDA->getPromotionByDate($todayDate);

    if ($promo && $promo['STATUS'] == 1) {
        $amountToPay = $amountToPay - ($amountToPay * $promo['DISCOUNT'] / 100);
    }


    if ($amountToPay > 200) {
        $shippingFee = 0.0; // Free shipping for orders above RM200
    }

    $sstAmount = round($amountToPay * $sstRate, 2);
    $amountToPay = round($amountToPay + $shippingFee + $sstAmount, 2);


    // calculate voucher
    if (isset($voucherID)) {
        $voucher = $userVoucherDA->getVoucherInfoByUVId($voucherID);
        if ($voucher) {
            $voucherDiscountPercentage = $voucher['discountPercent']; // e.g., 5
            $maxCap = $voucher['limitedPrice']; // e.g., 30

            // Calculate the voucher discount
            $voucherDiscount = $amountToPay * ($voucherDiscountPercentage / 100);

            // Ensure the discount does not exceed the maximum cap
            $voucherDiscount = min($voucherDiscount, $maxCap);

            // Apply the voucher discount to the subtotal
            $amountToPay -= $voucherDiscount;
        }
    }

    $amountToPay = round($amountToPay, 2);
    $order['TOTALAMOUNT'] = $amountToPay;


    $newBalance =  (float)($wallet - $amountToPay);
    $newMemberPoint = (int)($memberPoint + $amountToPay);
    $userDA->updateUserBalance($user['id'], $newBalance);
    $success = $userDA->updateUserMemberPoint($user['id'], $newMemberPoint);

    // update user session
    $_SESSION['user']['wallet'] = $newBalance;
    $_SESSION['user']['memberPoint'] = $newMemberPoint;


    // echo "update user member point: " . var_dump($success) . "<br>";
    // echo "user id: " . var_dump($user['id']) . "<br>";
    // echo "wallet: " . var_dump($wallet) . "<br>";
    // echo "amountToPay: " . var_dump($amountToPay) . "<br>";
    // echo "newBalance: " . var_dump($newBalance) . "<br>";
    // echo "memberPoint: " . var_dump($memberPoint) . "<br>";
    // echo "newMemberPoint: " . var_dump($newMemberPoint) . "<br>";

    // update product stock
    foreach ($orderlines as $orderline) {
        $product = $productDA->getProductById($orderline['PRODUCTID']);

        $buyAmount = $orderline['PRODUCTQTY'];
        $productStock = $product['STOCKQTY'];

        $updatedStockQty = $productStock - $buyAmount;


        // echo "productid: " . var_dump($product['productID']) . "<br>";
        // echo "buyAmount: " . var_dump($buyAmount) . "<br>";
        // echo "productStock: " . var_dump($productStock) . "<br>";
        // echo "updatedStockQty: " . var_dump($updatedStockQty) . "<br>";


        $productDA->updateStock($product['productID'], $updatedStockQty);
    }


    // update order status
    $orderDA->makeOrderPayment($order);

    // echo "order total amount: " . var_dump($order['TOTALAMOUNT']) . "<br>";


    // update voucher status used
    if ($voucherID != '') {
        $userVoucher = $userVoucherDA->getVoucherInfoByUVId($voucherID);
        $userVoucherDA->deleteUserVoucherById($userVoucher['user_voucher_id'], true);
        $userVoucherDA->setOrderIdByUserVoucherId($userVoucher['user_voucher_id'], $orderID);
    }

    // echo "voucher id: " . var_dump($voucherID) . "<br>";
    // echo "voucher: " . var_dump($voucher) . "<br>";
    // echo "voucherDiscountPercentage: " . var_dump($voucher['discountPercent']) . "<br>";
    // echo "amountToPay: " . var_dump($amountToPay) . "<br>";
    // echo "user voucher id: " . var_dump($userVoucher['user_voucher_id']) . "<br>";
    // echo "voucher is redeemed: " . var_dump($userVoucher['is_redeemed']) . "<br>";





    // orderline no need update
    // Redirect to the payment success page with the order ID
    header("Location: /views/payment/paymentSuccess.php?orderId=" . urlencode($orderID));
}
