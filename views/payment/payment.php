<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Payment</title>
    <!-- Link CSS -->
    <link rel="stylesheet" href="../../assets/css/payment.css" />
    <!-- Fonts and Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&display=swap" rel="stylesheet">
    <?php include '../../templates/header.php'; ?>



    <?php

    require_once(__DIR__ . '/../../includes/database/orderDA.php');
    require_once(__DIR__ . '/../../includes/database/productDA.php');
    require_once(__DIR__ . '/../../includes/database/orderLineDA.php');
    require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');
    require_once(__DIR__ . '/../../includes/database/promotionDA.php');
    require_once(__DIR__ . '/../../includes/database/vouchersDA.php');
    require_once(__DIR__ . '/../../includes/database/userVoucherDA.php');


    //$order = $_SESSION['order'] ?? null;
    // Extract user data from the session
    $user = $_SESSION['user'] ?? [];
    checkIsLogin($user);

    $cartlineId = $_POST['cartlineId'] ?? '';
    $cartId = $_POST['cartId'] ?? '';


    $orderDA = new orderDA();
    $orderlineDA = new orderLineDA();
    $productDA = new productDA();
    $promoDA = new PromotionDA();
    $userVoucherDA = new UserVoucherDA();
    $voucherDA = new VoucherDA();

    $orderIDString = isset($_GET['orderId']) ? $_GET['orderId'] : null;

    $shippingFee = 25.0; // Fixed shipping fee
    $sstRate = 0.06; // SST rate
    $subtotal = 0;
    $sstAmount = 0;
    $totalAmount = 0;

    // Get the order details by calling the function
    $orderDetails = $orderDA->getOrdersByOrderId($orderIDString);


    $orderlines = $orderlineDA->getOrderLineByOrderId($orderDetails['ORDERID']);

    $productTotal = 0;
    $subtotal = 0;
    foreach ($orderlines as $orderline) {
        $product = $productDA->getProductById($orderline['PRODUCTID']);


        $productTotal = $orderline['PRODUCTQTY'] * $product['UNITPRICE'];
        $subtotal += $productTotal;
    }


    // Retrieve the promotion
    date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone
    $todayDate = date('Y-m-d');  //today date
    $promo = $promoDA->getPromotionByDate($todayDate);

    if ($promo && $promo['STATUS'] == 1) {
        $subtotal = $subtotal - ($subtotal * $promo['DISCOUNT'] / 100);
    }





    if ($subtotal > 200) {
        $shippingFee = 0.0; // Free shipping for orders above RM200
    }

    $sstAmount = round($subtotal * $sstRate, 2);
    $totalAmount = round($subtotal + $shippingFee + $sstAmount, 2);


    $totalAmountAfterVoucher = null;

    //calculate if voucher deduct
    $voucher_id = isset($_GET['voucher_id']) ? $_GET['voucher_id'] : null;
    if ($voucher_id) {
        $voucher = $userVoucherDA->getVoucherInfoByUVId($voucher_id);
        if ($voucher) {
            $voucherDiscountPercentage = $voucher['discountPercent']; // e.g., 5
            $maxCap = $voucher['limitedPrice']; // e.g., 30

            // Calculate the voucher discount
            $voucherDiscount = $totalAmount * ($voucherDiscountPercentage / 100);

            // Ensure the discount does not exceed the maximum cap
            $voucherDiscount = min($voucherDiscount, $maxCap);

            // Apply the voucher discount to the subtotal
            $totalAmountAfterVoucher = $totalAmount;
            $totalAmountAfterVoucher -= $voucherDiscount;
        }
    }

    ?>
</head>

<body>
    <div class="container">
        <h1>Payment</h1> <!-- Title is above the content -->
        <img alt="Payment Logos"
            title="Payment Logos"
            src="../../assets/images/credit-card.png"
            width="250" height="auto"
            id="logo" />

        <div class="payment-container">

            <!-- Payment Methods Section (Left Side) -->
            <div class="payment-methods">
                <h3>Payment Methods</h3>
                <div class="payment-tabs">
                    <div class="tab" id="card-tab">
                        <img src="../../assets/images/credit-card1.png" alt="Card Logo" style="width: 40px; margin-right:10px;padding-top: 10px;">
                        <span>Payment by Card</span>
                    </div>
                    <div class="tab" id="bank-tab">
                        <img src="../../assets/images/globe.png" alt="Banking Logo" style="width: 40px; margin-right:10px;padding-top: 10px;">
                        <span>Online Banking</span>
                    </div>
                    <div class="tab" id="ewallet-tab">
                        <img src="../../assets/images/ewallet.png" alt="Wallet Logo" style="width: 40px; margin-right:10px;padding-top: 10px;">
                        <span>TNG E-wallet</span>
                    </div>
                    <div class="tab" id="pwallet-tab">
                        <img src="../../assets/images/wallet.png" alt="Wallet Logo" style="width: 40px; margin-right:10px;padding-top: 10px;">
                        <span>WoW wallet</span>
                    </div>
                </div>

                <!-- Card Payment -->
                <div class="payment-form" id="card-payment" style="display: none;">
                    <h4>Pay by Card</h4>
                    <form action="/controllers/otherPaymentController.php" method="post">
                        <input type="hidden" name="orderID" value="<?= $orderDetails['ORDERID'] ?>" />
                        <input type="hidden" name="voucherID" value="<?= $voucher_id ?>" />

                        <div class="form-group">
                            <label for="number">Card Number</label>
                            <input type="text" id="number" name="number" class="cc-number" placeholder="Card number" maxlength="19" required />
                        </div>
                        <div class="form-group">
                            <label for="e-date">Expiry Date</label>
                            <input type="text" id="e-date" name="e-date" class="cc-exp" placeholder="MM/YY" maxlength="5" required />
                        </div>
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="text" id="cvv" name="cvv" class="cc-cvv" placeholder="CVV" maxlength="3" required />
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="example@email.com" required />
                        </div>
                        <input type="hidden" name="paymentMethod" value="Pay By Card" />
                        <button type="submit">PAY NOW</button>
                        <!-- Cancel and Back to Order History Button -->
                        <div class="cancel-button">
                            <a href="/views/order/orderHistory.php" class="cancel-btn">Back</a>
                        </div>
                    </form>
                </div>

                <!-- Bank Payment -->
                <div class="payment-form" id="bank-payment" style="display: none;">
                    <h4>Pay by Online Banking</h4>
                    <form action="/controllers/otherPaymentController.php" method="post">
                        <input type="hidden" name="orderID" value="<?= $orderDetails['ORDERID'] ?>" />
                        <input type="hidden" name="voucherID" value="<?= $voucher_id ?>" />
                        <div class="form-group">
                            <label for="bank-name">Bank Name</label>
                            <select name="bank-name" id="bank-name" required>
                                <option value="">Select a Bank...</option>
                                <option>Ambank(Malaysia) Berhad</option>
                                <option>Bank Islam Malaysia</option>
                                <option>CIMB Bank Berhad</option>
                                <option>CitiBank Berhad</option>
                                <option>HSBC Bank Malaysia Berhad</option>
                                <option>Hong Leong Bank Berhad</option>
                                <option>Maybank</option>
                                <option>RHB Bank</option>
                                <option>Public Bank</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="bankAcc">Account Number</label>
                            <input type="text" id="bankAcc" name="bankAcc" maxlength="12" required />
                        </div>
                        <div class="form-group">
                            <label for="bankPass">Password (6 digit)</label>
                            <input type="password" id="bankPass" name="bankPass" maxlength="6" required />
                        </div>
                        <input type="hidden" name="paymentMethod" value="Online Banking" />
                        <button type="submit">PAY NOW</button>
                        <!-- Cancel and Back to Order History Button -->
                        <div class="cancel-button">
                            <a href="/views/order/orderHistory.php" class="cancel-btn">Back</a>
                        </div>
                    </form>
                </div>

                <!-- E-wallet Payment -->
                <div class="payment-form" id="ewallet-payment" style="display: none;">
                    <h4>Pay by TNG E-wallet</h4>
                    <form action="/controllers/otherPaymentController.php" method="post">
                        <input type="hidden" name="orderID" value="<?= $orderDetails['ORDERID'] ?>" />
                        <input type="hidden" name="voucherID" value="<?= $voucher_id ?>" />
                        <div class="form-group">
                            <label for="phone-number">Phone Number</label>
                            <input type="text" id="phone-number" name="phone-number" maxlength="12" required />
                        </div>
                        <div class="form-group">
                            <label for="tng-pass">Password (6 digit)</label>
                            <input type="password" id="tng-pass" name="tng-pass" maxlength="6" required />
                        </div>
                        <input type="hidden" name="paymentMethod" value="TNG E-Wallet" />
                        <button type="submit">PAY NOW</button>
                        <!-- Cancel and Back to Order History Button -->
                        <div class="cancel-button">
                            <a href="/views/order/orderHistory.php" class="cancel-btn">Back</a>
                        </div>
                    </form>
                </div>

                <!-- WoW wallet Payment -->
                <div class="payment-form" id="pwallet-payment" style="display: none;">
                    <h4>Pay by WoW-wallet</h4>
                    <?php
                    $totalAmount = round($totalAmount, 2);

                    if ($totalAmountAfterVoucher != null) {
                        $totalAmountAfterVoucher = round($totalAmountAfterVoucher, 2);
                    } else {
                        $totalAmountAfterVoucher = $totalAmount;
                    }


                    if ($user['wallet'] >= $totalAmount || $user['wallet'] >= $totalAmountAfterVoucher) { ?>
                        <form action="/controllers/wowpetWalletPaymentController.php" method="post">
                            <input type="hidden" name="orderID" value="<?= $orderDetails['ORDERID'] ?>" />
                            <input type="hidden" name="voucherID" value="<?= $voucher_id ?>" />
                            <div class="form-group">
                                <p>Your Balance: RM <?= $user['wallet'] ?></p>
                                <p>Remaining wallet: RM <?= number_format($user['wallet'] - (isset($totalAmountAfterVoucher) ? $totalAmountAfterVoucher : $totalAmount), 2) ?></p>

                                <a href="/views/user/topUp.php">Do you want to top-up?</a>
                            </div>
                            <button type="submit">PAY NOW</button>
                            <!-- Cancel and Back to Order History Button -->
                            <div class="cancel-button">
                                <a href="/views/order/orderDetails.php?orderId=<?= $orderIDString ?>" class="cancel-btn">Back</a>
                            </div>

                        </form>
                    <?php } else { ?>
                        <form action="/controllers/wowpetWalletPaymentController.php" method="post">
                            <input type="hidden" name="orderID" value="<?= $orderDetails['ORDERID'] ?>" />
                            <div class="form-group">
                                <p>Your Balance: RM <?= $user['wallet'] ?></p>
                                <a href="/views/user/topUp.php">Do you want to top-up?</a>
                            </div>
                            <button disabled>You do not have enough money</button>
                        </form>

                    <?php } ?>

                </div>
            </div>

            <!-- Order Summary Section (Right Side) -->
            <div class="order-summary">
                <h2>Order Summary</h2>
                <div style="display: flex; align-items: center;font-weight: bold; padding: 20px 0 0 0;">
                    <span>Malaysia Time</span>
                    <img src="../../assets/images/clock.png" alt="Card Logo" style="width: 80px; margin-left:10px;">
                </div>
                <?php date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone 
                ?>
                <p><?= date('Y-m-d H:i:s'); ?></p>

                <?php if (!empty($orderDetails)) {
                ?>

                    <p>Subtotal: RM <?= number_format($subtotal, 2); ?></p>
                    <p>Shipping Fee: RM <?= number_format($shippingFee, 2); ?></p>
                    <p>Sales Tax (SST 6%): RM <?= number_format($sstAmount, 2); ?></p>
                    <?php if (isset($voucher_id) && $voucher_id != '') { ?>
                        <p>Total (Before Voucher): RM <?= number_format($totalAmount, 2); ?></p>
                        <p>Voucher Discount: RM<?= number_format($voucherDiscount, 2); ?></p>
                        <?php $totalAmount -= $voucherDiscount ?>
                        <p>Total (After Voucher): RM <?= number_format($totalAmount, 2); ?></p>

                    <?php } else { ?>
                        <p>Total: RM <?= number_format($totalAmount, 2); ?></p>

                    <?php } ?>
                <?php } else { ?>
                    <p>No order details available.</p>
                <?php } ?>
            </div>





        </div>
        <script src="../../assets/js/payment.js"></script>
</body>

</html>