<?php
session_start();
// require_once '../../control/MaintainOrderControl.php';
// require_once '../../control/MaintainProductControl.php';
// require_once '../../control/MaintainAccountControl.php';
// require_once '../../domain/Account.php';
// require_once '../../domain/Order.php';
// require_once '../../domain/Product.php';
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');
require_once(__DIR__ . '/../../includes/database/orderLineDA.php');
require_once(__DIR__ . '/../../includes/database/categoryDA.php');
require_once(__DIR__ . '/../../includes/utilities/orderLineToProductIdQty.php');
//user  in header

$orderLineDA = new OrderLineDA();
$categoryDA = new CategoryDA();

$sortBy = $_GET['sortBy'] ?? 'TotalQty';
$startDate = $_GET['startDate'] ?? '';
$endDate = $_GET['endDate'] ?? '';
$limitedTo = $_GET['limitedTo'] ?? 10;
// if (!empty($startDate)) {
//     $startDateStr = (new DateTime($startDate))->format('Y-m-d 00:00:00');
// } else {
//     $startDateStr = date('Y-m-d 00:00:00', strtotime('first day of this month'));
// }

// if (!empty($endDate)) {
//     $endDateStr = (new DateTime($endDate))->format('Y-m-d 23:59:59');
// } else {
//     $endDateStr = date('Y-m-d 23:59:59', strtotime('last day of this month'));
// }


date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone
$date = date('Y-m-d');  //today date

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 10; // Change as needed

$orderlines = $orderLineDA->getOrderlinesByStatusAndDateRange('Paid', $startDate, $endDate, $page, 1000000);
$processedOrderlines = orderlinesToProductSummary($orderlines, $limitedTo); //limit to top 10

// Call the function to get top 10 sales products based on parameters
$products = productIdQtyToCustomProducts($processedOrderlines);
$products = sortProducts($products, $sortBy, 'DESC');
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsManager($user);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WOWPET | Sales Report</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />
    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
    <link rel="stylesheet" href="../../assets/css/adminTable.css" />
    <!-- Boxicons CSS -->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body id="salesReportPage">
    <?php include(__DIR__ . '/../../templates/manageNavBar.php'); ?>

    <div class="body-content">
        <section class="content" id="salesReport">
            <?php            
            if ($products && !empty($products)) {
            ?>
                <div class="table-container">
                    <div class="table-wrapper">
                        <table>
                            <caption>TOP <b><?= $limitedTo ?></b> Sales Products</caption>
                            <thead>
                                <tr>
                                    <td>Rank</td>
                                    <td>Product ID</td>
                                    <td>Name</td>
                                    <td>Pet Type</td>
                                    <td>Category</td>
                                    <td>Total Ordered Time</td>
                                    <td>Total Qty</td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                for($i = 0; $i < count($products); $i++) { 
                                    $category = $categoryDA->getSuppliesAndPetTypeByCategoryId($products[$i]['CATEGORYID']); //array contain supplies_type, pet_type
                                ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td><?= htmlspecialchars($products[$i]['PRODUCTID']) ?></td>
                                        <td><?= htmlspecialchars($products[$i]['NAME']) ?></td>
                                        <td><?= htmlspecialchars($products[$i]['pet_type']) ?></td>
                                        <td><?= htmlspecialchars($products[$i]['supplies_type']) ?></td>
                                        <td><?= htmlspecialchars($products[$i]['TOTALORDEREDTIME']) ?></td>
                                        <td><?= htmlspecialchars($products[$i]['TOTALQTY']) ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <!-- Pagination -->
                    <div class="pagination">
                        Page:
                        <?php
                        $totalPages = ceil(count($processedOrderlines) / $itemsPerPage);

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
            <?php
            } else {
                echo '<p>No sales records found.</p>';
            }
            ?>
        </section>
    </div>
    <script src="../../assets/js/adminDarkMode.js"></script>
    <script src="../../assets/js/statusFilter.js"></script>
</body>

</html>
