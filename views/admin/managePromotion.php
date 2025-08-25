<?php 
session_start(); 
require_once(__DIR__ . '/../../includes/database/promotionDA.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsManager($user);

$promoDA = new PromotionDA();

// Get search, sort, and page parameters from the form submission or set defaults
$searchBy = $_GET['searchBy'] ?? '';
$sortBy = $_GET['sortBy'] ?? 'PROMOTIONID';
$sortOrder = $_GET['sortOrder'] ?? 'ASC';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 10; // Change as needed

// Retrieve the promotion list from the session
$promoList = $promoDA->getAllPromotionsFiltered($searchBy, $sortBy, $sortOrder, $page, $itemsPerPage);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WOWPET | Manage Promotion</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png"/>
    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
    <link rel="stylesheet" href="../../assets/css/adminTable.css" />
    <!-- Boxicons CSS -->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
</head>
<body id="manageStaffPage">
    <?php include (__DIR__ . '/../../templates/manageNavBar.php');?>

    <div class="body-content">
        <section class="content">
            <?php if (!empty($promoList)): ?>
            <div class="table-container">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <td>Promo ID</td>
                                <td>Description</td>
                                <td>Discount</td>
                                <td colspan="3">Valid Date</td>
                                <td>Status</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($promoList as $promo): ?>
                            <tr>
                                <td>
                                    <a href="promoProfile.php?id=<?= htmlspecialchars($promo['PROMOTIONID']) ?>" class="tableHref">
                                        <?= htmlspecialchars($promo['PROMOTIONID']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($promo['DESCRIPTION']) ?></td>
                                <td><?= htmlspecialchars($promo['DISCOUNT']) ?>%</td>
                                <td class="no-right-border align-right"><?= htmlspecialchars($promo['STARTDATE']) ?></td>
                                <td class="no-right-border no-left-border align-center padding0">to</td>
                                <td class="no-left-border align-left"><?= htmlspecialchars($promo['ENDDATE']) ?></td>
                                <?php if ($promo['STATUS']): ?>
                                <td class="align-items-center">
                                    <button type="button" class="btn-primary" disabled>Active</button>
                                </td>
                                <?php else: ?>
                                <td> - </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div class="pagination">
                        Page:
                        <?php
                        $totalPromotions = $promoDA->getTotalPromotions($searchBy); // Implement this method to get the total count of promotions
                        $totalPages = ceil($totalPromotions / $itemsPerPage);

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
            <?php else: ?>
            <p>No promotion records found.</p>
            <?php endif; ?>
        </section>
    </div>

    <script src="../../assets/js/adminDarkMode.js"></script>
</body>
</html>
