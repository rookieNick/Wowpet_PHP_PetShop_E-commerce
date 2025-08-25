<?php


require_once(__DIR__ . '/../../includes/database/productDA.php');
require_once(__DIR__ . '/../../includes/database/categoryDA.php');
require_once(__DIR__ . '/../../includes/database/productImgDA.php');
require_once(__DIR__ . '/../../includes/utilities/orderLineToProductIdQty.php');


$productDA = new productDA();
$categoryDA = new CategoryDA();
$productImgDA = new ProductImgDA();

// Get search, sort, and page parameters from the form submission or set defaults
$searchBy = $_GET['searchBy'] ?? '';
$sortBy = $_GET['sortBy'] ?? 'productID';
$sortOrder = $_GET['sortOrder'] ?? 'ASC';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 10; // Change as needed


// Fetch distinct values for filters
$suppliesTypes = $categoryDA->getDistinctSuppliesTypes();
$petTypes = $categoryDA->getDistinctPetTypes();

// Call the function to get top 10 sales products based on parameters
$products = productIdQtyToProducts($processedOrderlines);
?>


<!DOCTYPE html>
<html lang="en" class="productSliderHTML">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fody Slider</title>
    <!-- <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" /> -->
    <link rel="stylesheet" href="/assets/css/productSlider.css">
    <style src="/assets/js/redirectJs.js"></style>
    <script src="/assets/js/blockInspect.js"></script>

</head>

<div class="productSliderBody">
    <section id="tranding">
        <div class="container">
            <h1 class="text-center section-subheading">Top 10 Trending Products</h1>
            <!-- <h1 class="text-center section-heading">Featured Products</h1> -->
        </div>
        <div class="container">
            <div class="swiper tranding-slider">
                <div class="swiper-wrapper">
                    <?php
                    foreach ($products as $product) {

                        $images = $productImgDA->getImagesByProductId($product['productID']);
                        $displayImage = $images[0]['imagePath'] ?? "";


                        $id = $product['productID'] ?? '';
                        $name = $product['NAME'] ?? '';
                        $description = $product['DESCRIPTION'] ?? '';
                        $price = $product['UNITPRICE'] ?? '';
                        $categoryID = $product['CATEGORYID'] ?? '';
                        $stock = $product['STOCKQTY'] ?? '';
                    ?>

                        <!-- Slide-start -->
                        <div class="swiper-slide tranding-slide">
                            <a class="tranding-slide-img" href="/views/product/productDetail.php?id=<?= $id ?>">

                                <img src="<?= $displayImage ?>" alt="Tranding">

                            <div class="tranding-slide-content">
                                <div class="tranding-slide-content-bottom">
                                    <h2 class="food-name">
                                        <?= $name ?>
                                    </h2>
                                    <!-- <h3 class="food-rating">
                                        <span>4.5</span>
                                        <div class="rating">
                                            <ion-icon name="star"></ion-icon>
                                            <ion-icon name="star"></ion-icon>
                                            <ion-icon name="star"></ion-icon>
                                            <ion-icon name="star"></ion-icon>
                                            <ion-icon name="star"></ion-icon>
                                        </div>
                                    </h3> -->
                                </div>
                            </div>
                        </a>
                        </div>
                        <!-- Slide-end -->
                    <?php } ?>
                </div>

                <!-- <div class="tranding-slider-control">
                    <div class="swiper-button-prev slider-arrow">
                        <ion-icon name="arrow-back-outline"></ion-icon>
                    </div>
                    <div class="swiper-button-next slider-arrow">
                        <ion-icon name="arrow-forward-outline"></ion-icon>
                    </div>
                    <div class="swiper-pagination"></div>
                </div> -->

            </div>
        </div>
    </section>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
    <script src="/assets/js/productSlider.js"></script>
</div>

</html>