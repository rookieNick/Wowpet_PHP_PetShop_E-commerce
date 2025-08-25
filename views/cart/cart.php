<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/cart.css">
    <?php include '../../templates/header.php'; ?>

    <?php
    require_once(__DIR__ . '/../../includes/database/cartDA.php');
    require_once(__DIR__ . '/../../includes/database/orderDA.php');
    require_once(__DIR__ . '/../../includes/database/cartLineDA.php');
    require_once(__DIR__ . '/../../includes/database/productDA.php');

    require_once(__DIR__ . '/../../includes/database/productImgDA.php');
    require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');
    require_once(__DIR__ . '/../../includes/database/promotionDA.php');

    checkIsLogin($user);

    $productImgDA = new ProductImgDA();
    $searchBy = $_GET['searchBy'] ?? '';

    $id = $user['id'] ?? '';

    $cartDA = new CartDA();
    $cartLineDA = new cartLineDA();
    $productDA = new productDA();
    $promoDA = new PromotionDA();



    $cartItemCount = 0;
    $cartItems = null;


    $cart = $cartDA->getCartByAccountId($user['id']);
    if ($cart) {
        $cartItemCount = $cartLineDA->getCartLineCountByCartId($cart['cart_id']);


        $cartItems = $cartLineDA->getCartLineByCartId($cart['cart_id']);



        // Get search, sort, and page parameters from the form submission or set defaults
        $searchBy = $_GET['searchBy'] ?? '';

        // Filter cart items based on the searchBy input
        $filteredCartItems = [];

        if (!empty($searchBy)) {
            // Check if the searchBy is a product ID or a product name and match against the cart line items
            foreach ($cartItems as $cartItem) {
                $product = $productDA->getProductById($cartItem['product_id']);
                $productName = strtolower($product['NAME']);
                $productId = $product['productID'];

                // If the searchBy matches the product name or product ID, add it to the filtered list
                if (strpos(strtolower($productName), strtolower($searchBy)) !== false || $productId == $searchBy) {
                    $filteredCartItems[] = $cartItem;
                }
            }
        } else {
            // If no search term, show all cart items
            $filteredCartItems = $cartItems;
        }
    }

    ?>

    <title>Cart - <?php echo $cartItemCount; ?> items</title>
</head>

<body>
    <section class="cart-search">
        <!-- Search and Sort Form -->
        <form method="GET" action="" class="search-form">
            <input type="text" class="form-control" name="searchBy" placeholder="Search all fields" value="<?= htmlspecialchars($searchBy) ?>">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </section>
    <section class="cart-section">
        <div class="container">
            <div class="row">

                <!-- Main Cart Items Section -->
                <div class="col-main">
                    <div class="card">
                        <div class="card-header">
                            <h5>Cart - <?php echo $cartItemCount; ?> items</h5>
                        </div>
                        <div class="card-body">

                            <form id="cart-form" action="../../controllers/createOrderController.php" method="post">
                                <?php if (empty($cartItems)): ?>
                                    <p>Your cart is empty. Start shopping now!</p>
                                    <?php if (empty($searchBy)): ?>
                                        <p> No item found </p>
                                    <?php endif ?>
                                <?php else: ?>
                                    <?php foreach ($filteredCartItems as $index => $cartItem): ?>
                                        <?php
                                        $product = $productDA->getProductById($cartItem['product_id']);

                                        $productId = $product['productID'];
                                        $productName = $product['NAME'];
                                        $productDescription = $product['DESCRIPTION'];
                                        $unitPrice = $product['UNITPRICE'];
                                        $stockQty = $product['STOCKQTY'];
                                        $isActive = $product['ISACTIVE'];

                                        $productQty = $cartItem['product_qty'];

                                        $images = $productImgDA->getImagesByProductId($productId);
                                        ?>

                                        <?php if ($isActive === "Active"): ?>
                                            <!-- Display Active Product -->
                                            <div class="cart-item" id="cart-item-<?php echo $productId; ?>">
                                                <div class="cart-checkbox">
                                                    <p style="display: none;" id="cartProductQty"><?= $productQty ?></p>
                                                    <input type="checkbox" name="selectedCartLineID[]" value="<?php echo $cartItem['cart_line_id']; ?>">
                                                </div>
                                                <div class="cart-image">
                                                    <img src="<?= $images[0]['imagePath'] ?>" alt="Product Image">
                                                </div>
                                                <div class="cart-details">
                                                    <p><strong><?php echo htmlspecialchars($productName); ?></strong></p>
                                                    <p style="display: none;"><?php echo htmlspecialchars($productDescription); ?></p>


                                                    <?php
                                                    // Retrieve the promotion
                                                    date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone
                                                    $todayDate = date('Y-m-d');  //today date
                                                    $promo = $promoDA->getPromotionByDate($todayDate);

                                                    $promotionPrice = -1;
                                                    if ($promo && $promo['STATUS'] == 1) {
                                                        $promotionPrice = $unitPrice - ($unitPrice * $promo['DISCOUNT'] / 100);
                                                    }
                                                    if ($promotionPrice > 0):

                                                    ?>
                                                        <p>Unit Price: RM <span class="beforePromo"><?php echo number_format($unitPrice, 2); ?></span> <span class="afterPromo" id="productUnitPrice"><?php echo number_format($promotionPrice, 2); ?></span></p>


                                                    <?php else: ?>
                                                        <p id="productUnitPrice">Unit Price: RM<?php echo number_format($unitPrice, 2); ?></p>
                                                    <?php endif; ?>

                                                    <p style="display: none;">In Stock: <?php echo $stockQty; ?></p>

                                                </div>
                                            </div>
                                            <hr>
                                        <?php else: ?>
                                            <!-- Display Inactive Product -->
                                            <div class="cart-item unavailable-item">
                                                <div class="cart-details">
                                                    <p><strong><?php echo htmlspecialchars($productName); ?></strong></p>
                                                    <p style="color: red;">This product is currently unavailable and cannot be purchased.</p>
                                                </div>
                                            </div>
                                            <hr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                            </form>
                        </div>
                    </div>
                </div>

                <!-- Function Section -->
                <div class="cart-actions">

                    <?php if (empty($cartItems)): ?>

                    <?php else: ?>
                        <?php foreach ($filteredCartItems as $index => $cartItem): ?>
                            <?php
                            $product = $productDA->getProductById($cartItem['product_id']);

                            $productId = $product['productID'];
                            $productName = $product['NAME'];
                            $productDescription = $product['DESCRIPTION'];
                            $unitPrice = $product['UNITPRICE'];
                            $stockQty = $product['STOCKQTY'];
                            $isActive = $product['ISACTIVE'];

                            $productQty = $cartItem['product_qty'];

                            // Retrieve the promotion
                            date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone
                            $todayDate = date('Y-m-d');  //today date
                            $promo = $promoDA->getPromotionByDate($todayDate);

                            $promotionPrice = -1;
                            if ($promo && $promo['STATUS'] == 1) {
                                $promotionPrice = $unitPrice - ($unitPrice * $promo['DISCOUNT'] / 100);
                            }
                            ?>
                            <div>
                                <?php if (trim(strtolower($isActive)) === "active"): ?>
                                    <!-- Quantity Controls and Total Price for Active Products -->
                                    <div class="quantity-controls">
                                        <!-- Pass product quantity in the form -->
                                        <input type="hidden" name="cartlineProductQty[<?php echo $productId; ?>]" value="<?php echo $productQty; ?>">
                                        <!-- Decrease and Increase Buttons -->
                                        <form action="../../controllers/cartProductDecrease.php" method="post" style="display:inline;">
                                            <input type="hidden" name="cartlineId" value="<?php echo $cartItem['cart_line_id']; ?>">
                                            <button class="decrease-button" type="submit">-</button>
                                        </form>
                                        <input type="number" value="<?php echo $productQty; ?>" disabled>
                                        <form action="../../controllers/cartProductIncrease.php" method="post" style="display:inline;">
                                            <input type="hidden" name="cartlineId" value="<?php echo $cartItem['cart_line_id']; ?>">
                                            <button class="increase-button" type="submit">+</button>
                                        </form>
                                    </div>

                                    <?php if ($promotionPrice > 0) { ?>
                                        <p>Total Price: RM<?php echo number_format($promotionPrice * $productQty, 2); ?></p>
                                    <?php } else { ?>
                                        <p>Total Price: RM<?php echo number_format($unitPrice * $productQty, 2); ?></p>
                                    <?php } ?>
                                <?php else: ?>
                                    <!-- Message for Inactive Products -->
                                    <p style="color: red;">This product is currently unavailable.</p>
                                <?php endif; ?>

                                <!-- Remove Item Form (Always Displayed) -->
                                <form id="removeCartLineForm" action="../../controllers/deleteCart.php" method="post" style="display:inline;">
                                    <input type="hidden" name="productId" value="<?php echo $productId; ?>">
                                    <input type="hidden" name="cartlineId" value="<?php echo $cartItem['cart_line_id']; ?>">
                                    <button type="submit" class="remove-button">Remove</button>
                                </form>
                            </div>

                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>


                <!-- Summary Section -->
                <div class="col-summary">
                    <div class="card">
                        <div class="card-header">
                            <h5>Summary</h5>
                        </div>
                        <div class="card-body">
                            <p>Total Selected Items: <span id="totalItems">0</span></p>
                            <p>Total Price: RM<span id="totalPrice">0.00</span></p>
                            <a class="view-orders-button" href="<?php echo $id > 0 ? '/views/order/orderHistory.php' : '/views/auth/login.php'; ?>">View My Orders</a>
                        </div>
                        <div class="submit-section">
                            <button type="submit" name="makeOrderBtn" form="cart-form" class="confirm-order-button" <?php echo $cartItemCount > 0 ? '' : 'disabled'; ?>>
                                Confirm selected items and make order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php include '../../templates/footer.php'; ?>
    <script src="../../assets/js/cart.js"></script>
</body>

</html>