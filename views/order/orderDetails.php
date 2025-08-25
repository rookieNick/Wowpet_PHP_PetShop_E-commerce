<?php
    session_start();
    // Include the necessary files
    require_once(__DIR__ . '/../../includes/database/orderDA.php');
    require_once(__DIR__ . '/../../includes/database/productImgDA.php');
    require_once(__DIR__ . '/../../includes/database/orderLineDA.php');
    require_once(__DIR__ . '/../../includes/database/productDA.php');
    require_once(__DIR__ . '/../../includes/database/userVoucherDA.php');
    require_once(__DIR__ . '/../../includes/database/refundDA.php');
    require_once(__DIR__ . '/../../includes/database/vouchersDA.php');
    require_once(__DIR__ . '/../../includes/database/promotionDA.php');

    $cartlineId = $_POST['cartlineId'] ?? '';
    $cartId = $_POST['cartId'] ?? '';

    // Initialize the required classes
    $orderDA = new OrderDA();
    $orderLineDA = new OrderLineDA();
    $productDA = new ProductDA();
    $productImgDA = new ProductImgDA();
    $refundDA = new RefundDA();
    $voucherDA = new VoucherDA();
    //user get from session first, if have header put below code under header.php
    $user_id = $_SESSION['user']['id'];
    $userVoucherDA = new UserVoucherDA();
    $promoDA = new PromotionDA();
    // Retrieve the promotion
    date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone
    $date = date('Y-m-d');  //today date
    $promo = $promoDA->getPromotionByDate($date);
    $promoDiscountPercent = 0;
    if ($promo && $promo['STATUS'] == 1) {       //if promo not null(in the date range) and activated
        $promoDiscountPercent = $promo['DISCOUNT'];               //this is int, so need to divide by 100
    }


    // Get search, sort, and page parameters from the form submission or set defaults
    $searchBy = $_GET['searchBy'] ?? '';
    $sortBy = $_GET['sortBy'] ?? 'expiry_date';
    $sortOrder = $_GET['sortOrder'] ?? 'ASC';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $itemsPerPage = 5; // Change as needed   wq can write 100

    //get value from voucher calculate total amt controller
    $voucher_id = isset($_GET['voucher_id']) ? $_GET['voucher_id'] : null;
    $voucher_code = isset($_GET['voucher_code']) ? $_GET['voucher_code'] : null;
    $discountAmount = isset($_GET['discountAmount']) ? $_GET['discountAmount'] : null;
    $discountedTotal = isset($_GET['totalAmount']) ? floatval($_GET['totalAmount']) : 0;
    $voucherAppliedSuccess = isset($_GET['voucherAppliedSuccess']) ? $_GET['voucherAppliedSuccess'] : false;

    //wk meow
    $promoToBeDeduct = isset($_GET['promoToBeDeduct']) ? $_GET['promoToBeDeduct'] : null;

    // Fetch all user vouchers based on filters
    $vouchers = $userVoucherDA->getAllAvailableUserVouchersFiltered(0, $searchBy, $sortBy, $sortOrder, $page, $itemsPerPage, $user_id);

    // Voucher fetching logic here...
    if (empty($vouchers)) {
        $voucherError = "No vouchers found for this user.";
    }

    // Get the order ID(s) from the URL (GET request)
    $orderIDString = isset($_GET['orderId']) ? $_GET['orderId'] : null;

    // Initialize variables
    $orderRecords = [];
    $shippingFee = 25.00;  // Default shipping fee
    $sstRate = 0.06;       // SST rate (6%)
    $status = "";          // Initialize status
    $subtotal = 0;         // Initialize subtotal
    $sstAmount = 0;        // Initialize SST amount    
    $totalAmount = 0;
    $enoughStock = "YES";  // Initialize stock status
    $paid = false;

    // Check if an order ID is provided
    if ($orderIDString) {

        $subtotal = 0;
        $sstAmount = 0;
        $status = "";
        // Fetch the order records for the given order ID
        $orderRecords = $orderDA->getOrdersByOrderId($orderIDString);

        if ($orderRecords != null) {
            $totalAmount = $orderRecords['TOTALAMOUNT'];
            if ($totalAmount != 0) {
                $paid = true;
            }
            $refundDetails = $refundDA->getRefundsByOrderId($orderIDString);
            if ($refundDetails != null) {
                $refundReason = $refundDetails[0]['REASONFORREFUND'];
                $actionMadeBy = $refundDetails[0]['ACTIONMADEBY'];
            }
            // Fetch the order lines for the given order ID (products)
            $orderLines = $orderLineDA->getOrderLineByOrderId($orderIDString);
            // Initialize an array to hold product details
            $productDetails = [];

            // Fetch the order lines for the given order ID (products)
            foreach ($orderLines as $orderLine) {
                $productID = $orderLine['PRODUCTID'];
                $productQty = $orderLine['PRODUCTQTY'];
                //$subtotal += $orderLine['SUBTOTAL'];

                $product = $productDA->getProductById($productID); // Assuming a method exists to get product by ID

                // Get the product name and price
                $productName = $product['NAME']; // Assuming 'NAME' is the column for product name
                $productPrice = $product['UNITPRICE']; // Assuming 'PRICE' is the column for product price
                $productImg = $productImgDA->getImagesByProductId($productID);
                $imagePath = '/assets/uploads/placeholder.jpg'; // Default placeholder

                if (!empty($productImg) && isset($productImg[0]['imagePath'])) {
                    $imagePath = $productImg[0]['imagePath']; // Use the exact path from the database
                    $imageFullPath = $_SERVER['DOCUMENT_ROOT'] . $imagePath;

                    if (!file_exists($imageFullPath)) {
                        error_log("Image not found at path: $imageFullPath");
                        $imagePath = '/assets/uploads/placeholder.jpg'; // Fallback
                    }
                }

                $productStock = $product['STOCKQTY'];
                if ($productQty > $productStock) {
                    $enoughStock = "NO";
                }

                $subtotal += ($productPrice * $productQty);
                // Add product details to the array
                $productDetails[] = [
                    'orderLineID' => $orderLine['ORDERLINEID'],
                    'productID' => $productID,
                    'quantity' => $productQty,
                    'productName' => $productName, // Add product name
                    'productPrice' => $productPrice, // Add product price
                    'productImage' => $imagePath,
                ];
            }



            $oriSubTotal = $subtotal;       //store original subtotal before voucher promo sst
            $promoToBeDeduct = $promoDiscountPercent * $subtotal / 100;
            $subtotalAfterPromo = $subtotal - $promoToBeDeduct;



            if ($voucherAppliedSuccess == false && ($orderRecords['STATUS'] !== "PAID" || !$paid)) {
                $totalAmount += $subtotal;
            }
            // Calculate SST amount
            $sstAmount = round($subtotalAfterPromo * $sstRate, 2);
            $aftersstAmount = $subtotalAfterPromo + $sstAmount;



            // Determine total amount based on order status
            $status = $orderRecords['STATUS'];
            if ($voucherAppliedSuccess == true && $status === "UNPAID") {
                $totalAmount = $discountedTotal;
            } elseif (($status === "UNPAID" || !$paid) && $voucherAppliedSuccess == false) {
                $afterShipping = round($aftersstAmount + $shippingFee, 2);
                $totalAmount = $afterShipping;
            } elseif ($status === "PAID") {
                $totalAmount = $totalAmount; // Shipping and SST already accounted
                $afterShipping = $totalAmount;  //for voucher used
            } else {
                $totalAmount = $totalAmount;
                echo "Warning: Unexpected order status encountered.";
            }
        } else {
            echo "No products found for this order.";
        }
    } else {
        echo "Invalid or missing order ID.";
    }

    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <link rel="stylesheet" href="../../assets/css/orderDetails.css" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Order Details</title>
        <?php include '../../templates/header.php'; ?>
    </head>

    <body>
        <section class="order-details-section">
            <div class="order-details-container">
                <div class="order-header">
                    <h5>Order Details</h5>
                </div>
                <div class="order-info">
                    <div class="order-id">
                        <p><strong>Order ID:</strong> <?= htmlspecialchars($orderIDString) ?></p>
                        <p><strong>Order Date:</strong> <?= htmlspecialchars($orderRecords['ORDERDATE']) ?></p>
                        <br />
                        <?php if ($status === "CANCELLED") { ?>
                            <p><strong>Order Cancelled Reason:</strong> <?= htmlspecialchars($refundReason) ?></p>
                            <p><strong>Action Made By : </strong> <?= htmlspecialchars($actionMadeBy) ?></p>
                        <?php } ?>
                        <?php if ($status === "REJECTED") { ?>
                            <p><strong>Your refund request is </strong> <?= htmlspecialchars($status) ?></p>
                        <?php } ?>
                    </div>

                    <div class="products-list">
                        <?php if (!empty($productDetails)) { ?>
                            <?php foreach ($productDetails as $orderDetail) { ?>
                                <div class="product-card">
                                    <div class="product-row">
                                        <img src="<?= htmlspecialchars($orderDetail['productImage']) ?>"
                                            alt="<?= htmlspecialchars($orderDetail['productName'] ?? 'Product Image') ?>"
                                            class="product-image" />

                                        <!-- Product Details -->
                                        <div class="product-details">
                                            <p><strong>Product ID:</strong> <?= htmlspecialchars($orderDetail['productID'] ?? 'Not available') ?></p>
                                            <p><strong>Product Name:</strong> <?= htmlspecialchars($orderDetail['productName'] ?? 'Not available') ?></p>
                                            <p><strong>Qty:</strong> <?= htmlspecialchars($orderDetail['quantity'] ?? 'Not available') ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } else { ?>
                            <p>No products found for this order.</p>
                        <?php } ?>
                    </div>
                    <?php if($status != "CANCELLED" && $status != "REJECTED") { ?>

                    <div class="order-summary">
                        <div class="summary-item">
                            <p>Subtotal</p>
                            <p>RM <?= number_format($oriSubTotal, 2) ?></p>
                        </div>
                        <?php if ($promoDiscountPercent > 0) { ?>
                            <div class="summary-item">
                                <p>Promotion <?= $promoDiscountPercent ?>% <?= $promo['DESCRIPTION'] ?></p>
                                <p>- RM <?= number_format($promoToBeDeduct, 2) ?></p>
                            </div>
                            <hr style="border: none; border-top: 2px solid black; margin-bottom: 8px;">
                            <div class="summary-item">
                                <p>Subtotal After Promotion</p>
                                <p>RM <?= number_format($subtotalAfterPromo, 2) ?></p>
                            </div>
                        <?php } ?>
                        <div class="summary-item">
                            <p>SST 6%</p>
                            <p>RM <?= number_format($sstAmount, 2) ?></p>
                        </div>
                        <hr style="border: none; border-top: 2px solid black; margin-bottom: 8px;">
                        <div class="summary-item">
                            <p>With SST 6%</p>
                            <p>RM <?= number_format($aftersstAmount, 2) ?></p>
                        </div>
                        <div class="summary-item">
                            <p>Shipping Fee</p>
                            <p>RM <?= number_format($shippingFee, 2) ?></p>
                        </div>

                        <?php if ($voucherAppliedSuccess) { ?>
                            <div>
                                <div class="vouchertitle">
                                    
                                </div>
                                <div>
                                -RM <?= number_format($discountAmount, 2) ?>

                                </div>
                            </div>
                            
                        <?php } ?>

                            <div class="voucher_container">

                        <form action="../../controllers/voucherCalculateTotalAmtController.php" method="POST" id="voucher-form">
                            <?php if ($status === "UNPAID") {
                                $toReturnAmount = $totalAmount + $discountAmount; //get back original price 
                            ?>

                                <input type="hidden" name="totalAmount" value="<?= htmlspecialchars($toReturnAmount) ?>">
                                <input type="hidden" name="userID" value="<?= htmlspecialchars($user_id) ?>">
                                <input type="hidden" name="orderId" value="<?= htmlspecialchars($orderIDString) ?>">

                                <section class="voucher-section">
                                    <div class="voucher-container">
                                        <?php if (!empty($vouchers)) { ?>
                                            <div class="voucher-radio-options">
                                                <label for="voucher-select">Voucher:</label>
                                                <select name="voucher_id" id="voucher-select" onchange="submitVoucherForm()">
                                                    <option value="">-- Select a Voucher --</option>
                                                    <?php foreach ($vouchers as $voucher) { ?>
                                                        <option value="<?= htmlspecialchars($voucher['user_voucher_id']) ?>"
                                                            <?php echo $voucher['is_redeemed'] ? 'disabled' : ''; ?>
                                                            <?php if ($voucher['user_voucher_id'] == $voucher_id) echo 'selected'; ?>>
                                                            <?= htmlspecialchars($voucher['user_voucher_id']) ?> -
                                                            <?= htmlspecialchars($voucher['description']) ?>,
                                                            Max cap: RM <?= number_format($voucher['limitedPrice'], 2) ?>
                                                            (Expiry: <?= htmlspecialchars($voucher['expiry_date']) ?>)
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>

                                        <?php } else { ?>
                                            <p><?= htmlspecialchars($voucherError) ?></p>
                                        <?php } ?>
                                    </div>
                                </section>


                            <?php } ?>
                        </form>
                        <?php if ($voucherAppliedSuccess) { ?>
                            <div class="right-align">
                                -RM <?= number_format($discountAmount, 2) ?>
                            </div>
                        <?php } ?>


                        </div>

                        <?php //view order history if have use voucher
                        $usedVoucher = $userVoucherDA->getVouchersByOrderId($orderIDString);
                        if (($status === "PAID" || $status === "WAITFORAPPROVAL") && $usedVoucher) {
                            $displaydiscountAmount = ($usedVoucher[0]['discountPercent'] / 100) * $totalAmount;

                            // Apply limited price cap if needed
                            if ($usedVoucher[0]['limitedPrice'] > 0 && $displaydiscountAmount > $usedVoucher[0]['limitedPrice']) {
                                $displaydiscountAmount = $usedVoucher[0]['limitedPrice'];
                            }
                            //$totalAmount -= $displaydiscountAmount;
                        ?>
                            <div class="summary-item">
                                <p>Voucher Used: <?= htmlspecialchars($usedVoucher[0]['user_voucher_id']) ?> -
                                    <?= htmlspecialchars($usedVoucher[0]['description']) ?>,
                                    Max cap: RM <?= number_format($usedVoucher[0]['limitedPrice'], 2) ?>
                                    (Expiry: <?= htmlspecialchars($usedVoucher[0]['expiry_date']) ?>)
                                </p>
                                <p>- RM <?= number_format($displaydiscountAmount, 2) ?></p>
                            </div>
                        <?php } ?>
                        <?php if($status != "WAITFORAPPROVAL") {?>
                        <div class="summary-item">
                            <p><strong>Total</strong></p>
                            <p><strong>RM <?= number_format($totalAmount, 2) ?></strong></p>
                        </div>
                        <?php } else { 
                            
                            $tempOrder = $orderDA->getOrdersByOrderId($orderIDString);
                            $totalAmount = $tempOrder['TOTALAMOUNT'];
                            
                            ?>
                        <div class="summary-item">
                            <p><strong>Total</strong></p>
                            <p><strong>RM <?= number_format($totalAmount, 2) ?></strong></p>
                        </div>
                        <?php } ?>
                    </div>

                    <?php } else { //is cancel or rejected
                        $tempOrder = $orderDA->getOrdersByOrderId($orderIDString);
                        $totalAmount = $tempOrder['TOTALAMOUNT'];
                        ?>
                        

                        <div class="order-summary">
                            <div class="summary-item">
                                <p><strong>Total</strong></p>
                                <p><strong>RM <?= number_format($totalAmount, 2) ?></strong></p>
                            </div>
                        </div>
                    <?php } ?>
                    <div class="payment-cancel-form">
                        <!-- Back Button Container -->
                        <div class="back-btn-container">
                            <a href="orderHistory.php" class="back-btn">Back </a>
                        </div>
                        <?php if ($status === "PAID") { ?>
                            <div class="paid-status-display-only">Order Paid</div>
                            <a href="orderCancellation.php?orderId=<?= urlencode($orderIDString) ?>" class="cancel-btn">Cancel Order</a>
                        <?php } elseif ($status === "WAITFORAPPROVAL" || $status === "CANCELLED") { ?>
                            <input type="submit" class="payment-btn refunded-btn disabled" value="Cancel Order" disabled />
                        <?php } elseif ($enoughStock === "NO") { ?>
                            <input type="submit" class="payment-btn disabled" value="Out of Stock" disabled />
                            <a href="orderCancellation.php?orderId=<?= urlencode($orderIDString) ?>" class="cancel-btn">Cancel Order</a>
                        <?php } else { ?>
                            <a href="/views/payment/payment.php?orderId=<?= $orderIDString ?> <?= isset($voucher_id) ? '&voucher_id=' . $voucher_id : '' ?>" name="payNow" class="payment-btn">Pay Now</a>

                            <a href="orderCancellation.php?orderId=<?= urlencode($orderIDString) ?>" class="cancel-btn">Cancel Order</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </section>

        <?php include '../../templates/footer.php'; ?>
    </body>

    </html>
    <!-- JavaScript to automatically submit the form -->
    <script>
        function submitVoucherForm() {
            document.getElementById('voucher-form').submit(); // Submit form when a voucher is selected
        }
    </script>