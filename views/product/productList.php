<?php
require_once(__DIR__ . '/../../includes/database/productDA.php');
require_once(__DIR__ . '/../../includes/database/categoryDA.php');
require_once(__DIR__ . '/../../includes/database/productImgDA.php');
require_once(__DIR__ . '/../../includes/database/promotionDA.php');
require_once(__DIR__ . '/../../includes/database/orderLineDA.php');
require_once(__DIR__ . '/../../includes/utilities/orderLineToProductIdQty.php');

$productDA = new productDA();
$categoryDA = new CategoryDA();
$productImgDA = new ProductImgDA();
$promoDA = new PromotionDA();
$orderLineDA = new orderLineDA();

// Get search, sort, and page parameters from the form submission or set defaults
$searchBy = $_GET['searchBy'] ?? '';
$sortBy = $_GET['sortBy'] ?? 'productID';
$sortOrder = $_GET['sortOrder'] ?? 'ASC';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 10; // Change as needed


// Fetch distinct values for filters
// $suppliesTypes = $categoryDA->getDistinctSuppliesTypes();
$petTypes = $categoryDA->getDistinctPetTypes();




// Call the function to get all products based on parameters
$products = $productDA->getAllActiveProducts($searchBy, $sortBy, $sortOrder, $page, $itemsPerPage);


// FIND ALL TIME HOT SELLING PRODUCT
$orderlines = $orderLineDA->getOrderlinesByStatusAndDateRange('Paid');
$processedOrderlines = orderlinesToProductSummary($orderlines, 10); //limit to top 10

// Call the function to get top 10 sales products based on parameters
$popularProducts = productIdQtyToProducts($processedOrderlines);
?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <link rel="stylesheet" href="/assets/css/productList.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/assets/js/clickShow.js" type="text/javascript"></script>
    <script src="/assets/js/blockInspect.js"></script>

</head>

<?php include "../../templates/header.php"; ?>


<body class="productListBody">


    <section>





        <div class="mid_section" id="mid_section">
            <!-- Pagination -->
            <div class="pagination">
                Page:
                <?php
                $totalProducts = $productDA->getTotalProducts($searchBy); // Implement this method to get the total count of products
                $totalPages = ceil($totalProducts / $itemsPerPage);

                for ($i = 1; $i <= $totalPages; $i++) {
                    // Add a CSS class if it's the current page
                    $currentPage = $_GET['page'] ?? 1;
                    $isActive = ($i == $currentPage) ? 'currentPage' : '';
                ?>
                    <span> | </span>
                    <a href="?searchBy=<?php echo htmlspecialchars($searchBy) ?>&sortBy=<?php echo htmlspecialchars($sortBy) ?>&sortOrder=<?php echo htmlspecialchars($sortOrder) ?>&page=<?php echo $i; ?>" class="<?= $isActive; ?>"><?php echo $i; ?></a>
                <?php
                }
                ?>
                <span> | </span>
            </div>

            <!-- Search and Sort Form -->
            <form method="GET" action="" class="search-form">
                <input type="text" class="form-control" name="searchBy" placeholder="Search all fields" value="<?= htmlspecialchars($searchBy) ?>">
                <select name="sortBy" class="form-select">
                    <option value="productID" <?= $sortBy === 'productID' ? 'selected' : '' ?>>Product ID</option>
                    <option value="NAME" <?= $sortBy === 'NAME' ? 'selected' : '' ?>>Name</option>
                    <option value="UNITPRICE" <?= $sortBy === 'UNITPRICE' ? 'selected' : '' ?>>Price</option>
                    <option value="STOCKQTY" <?= $sortBy === 'STOCKQTY' ? 'selected' : '' ?>>Stock Quantity</option>
                </select>
                <select name="sortOrder" class="form-select">
                    <option value="ASC" <?= $sortOrder === 'ASC' ? 'selected' : '' ?>>Ascending</option>
                    <option value="DESC" <?= $sortOrder === 'DESC' ? 'selected' : '' ?>>Descending</option>
                </select>
                <button type="submit" class="btn btn-primary">Search & Sort</button>
            </form>

        </div>




        <div class="bottom_section">
            <div class="bottom_left_section">
                <div class="bottom_left_section_category">Category</div>
                <?php foreach ($petTypes as $index => $petType) { ?>
                    <div class="pet-type">
                        <span class="pet-type-select"><?= $petType ?></span>
                        <img class="drop_down_icon" id="drop_down_icon" src="/assets/images/arrow_down_icon.png" data-index="<?= $index ?>" />
                        <div class="supplies-types" data-index="<?= $index ?>" style="display: none;">
                            <?php
                            $categorySuppliesTypes = $categoryDA->getCategoryByPetTypes($petType);
                            foreach ($categorySuppliesTypes as $suppliesType) {

                            ?>
                                <div class="supplies-type-div">
                                    <a href="productList.php?searchBy=<?= $suppliesType['categoryID'] ?>" class="supplies-type-select"><?= $suppliesType['supplies_type'] ?></a>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                <?php } ?>

            </div>
            <div class="container">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <div class="product">
                            <a href="productDetail.php?id=<?= htmlspecialchars($product['productID']) ?>">
                                <?php
                                $images = $productImgDA->getImagesByProductId($product['productID']);
                                $displayImage = $images[0]['imagePath'] ?? "";



                                // Retrieve the promotion
                                date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone
                                $todayDate = date('Y-m-d');  //today date
                                $promo = $promoDA->getPromotionByDate($todayDate);

                                $promotionPrice = -1;
                                if ($promo && $promo['STATUS'] == 1) {
                                    $promotionPrice = $product['UNITPRICE'] - ($product['UNITPRICE'] * $promo['DISCOUNT'] / 100);
                                }
                                ?>
                                <img class="product_display_img" src="<?= $displayImage ?>">
                            </a>
                            <div class="overview">
                                <h1>
                                    <a href="productDetail.php?id=<?= htmlspecialchars($product['productID']) ?>">
                                        <?php
                                        $isPopular = false;
                                        foreach ($popularProducts as $popularProduct) {
                                            if ($product['productID'] == $popularProduct['productID']) {
                                                $isPopular = true;
                                                break;
                                            }
                                        }
                                        ?>

                                        <?= htmlspecialchars($product['NAME']) ?>
                                    </a>
                                </h1>
                                <h2 class="price" id="price">
                                    <?php

                                    if ($isPopular == true) {
                                    ?>
                                        <img src="/assets/images/hot-deal.png" class="popular_icon">
                                    <?php
                                    }
                                    ?>
                                    <?php if ($promotionPrice > 0): ?>
                                        <span class="original_price">RM <?= number_format($product['UNITPRICE'], 2) ?></span><span class="promotion-price">RM <?= number_format($promotionPrice, 2) ?></span><span class="promotion_percentage"><?= $promo['DISCOUNT'] ?> %</span>


                                    <?php else: ?>
                                        RM <?= number_format($product['UNITPRICE'], 2) ?>
                                    <?php endif; ?>
                                </h2>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No products found.</p>
                <?php endif; ?>
            </div>



        </div>












    </section>


</body>

</html>