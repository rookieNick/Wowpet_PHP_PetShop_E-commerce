<?php
session_start();
require_once(__DIR__ . '/../../includes/database/productDA.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');
require_once(__DIR__ . '/../../includes/database/orderLineDA.php');
require_once(__DIR__ . '/../../includes/utilities/orderLineToProductIdQty.php');


$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsAdmin($user);
$productDA = new productDA();
$orderLineDA = new orderLineDA();

// Get search, sort, and page parameters from the form submission or set defaults
$searchBy = $_GET['searchBy'] ?? '';
$sortBy = $_GET['sortBy'] ?? 'productID';
$sortOrder = $_GET['sortOrder'] ?? 'ASC';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 10; // Change as needed

// Call the function to get all products based on parameters
$products = $productDA->getAllProducts($searchBy, $sortBy, $sortOrder, $page, $itemsPerPage);



// FIND ALL TIME HOT SELLING PRODUCT
$orderlines = $orderLineDA->getOrderlinesByStatusAndDateRange('Paid');
$processedOrderlines = orderlinesToProductSummary($orderlines, 10); //limit to top 10

// Call the function to get top 10 sales products based on parameters
$popularProducts = productIdQtyToProducts($processedOrderlines);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Products</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />
    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
    <link rel="stylesheet" href="../../assets/css/adminTable.css" />
    <link rel="stylesheet" href="../../assets/css/manageProduct.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/assets/js/batchProductStatusUpdate.js"></script>
    <!-- Boxicons CSS -->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
    <script src="/assets/js/blockInspect.js"></script>
</head>

<body id="manageProductPage">
    <?php include(__DIR__ . '/../../templates/manageNavBar.php'); ?>

    <div class="body-content">
        <section class="content">
            <div class="table-container">
                <div class="table-wrapper">


                    <button id="toggleActivationButton" class="activation-button">Activate</button>


                    <table>
                        <thead>
                            <tr>
                                <td><input type="checkbox" id="selectAll" /></td> <!-- Select All Checkbox -->
                                <td>Product ID</td>
                                <td>Name</td>
                                <td>Description</td>
                                <td>Unit Price</td>
                                <td>Category ID</td>
                                <td>Stock Quantity</td>
                                <td>Active</td>
                            </tr>
                        </thead>
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" class="selectProduct" data-id="<?= htmlspecialchars($product['productID']) ?>" data-active="<?= htmlspecialchars($product['ISACTIVE']) ?>" />
                                    </td>
                                    <td>
                                        <?php
                                        if ($product['STOCKQTY'] < 100) { ?>
                                            <img src="/assets/images/warning.png" width="25" height="25">
                                        <?php } ?>
                                        <?php
                                        $isPopular = false;
                                        foreach ($popularProducts as $popularProduct) {
                                            if ($product['productID'] == $popularProduct['productID']) {
                                                $isPopular = true;
                                                break;
                                            }
                                        }
                                        if ($isPopular == true) { ?>
                                            <img src="/assets/images/hot-deal.png" width="25" height="25">
                                        <?php } ?>

                                        <a href="/views/admin/productProfile.php?id=<?= $product['productID'] ?>" class="tableHref"><?php echo htmlspecialchars($product['productID']); ?></a>
                                    </td>
                                    <td><?php echo htmlspecialchars($product['NAME']); ?></td>
                                    <td><?php echo htmlspecialchars($product['DESCRIPTION']); ?></td>
                                    <td><?php echo htmlspecialchars($product['UNITPRICE']); ?></td>
                                    <td><?php echo htmlspecialchars($product['CATEGORYID']); ?></td>
                                    <td><?php echo htmlspecialchars($product['STOCKQTY']); ?></td>
                                    <td><?php echo htmlspecialchars($product['ISACTIVE']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8">No products found.</td>
                            </tr>
                        <?php endif; ?>
                    </table>

                    <!-- Pagination -->
                    <div class="pagination">
                        Page:
                        <?php
                        $totalProducts = $productDA->getTotalProducts($searchBy); // Implement this method to get the total count of products
                        $totalPages = ceil($totalProducts / $itemsPerPage);

                        for ($i = 1; $i <= $totalPages; $i++) { ?>
                            <a> | </a>
                            <a href="?searchBy=<?php echo htmlspecialchars($searchBy) ?>&sortBy=<?php echo htmlspecialchars($sortBy) ?>&sortOrder=<?php echo htmlspecialchars($sortOrder) ?>&page=<?php echo $i; ?>" class="tableHref"><?php echo $i; ?></a>
                        <?php
                        }
                        ?>
                        <a> | </a>
                    </div>
                </div>
            </div>



        </section>
    </div>

    <script src="../../assets/js/adminDarkMode.js"></script>
</body>

</html>