<?php 
session_start(); 
require_once(__DIR__ . '/../../includes/database/vouchersDA.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsManager($user);

$voucherDA = new VoucherDA();

// Get search, sort, and page parameters from the form submission or set defaults
$searchBy = $_GET['searchBy'] ?? '';
$sortBy = $_GET['sortBy'] ?? 'VOUCHER_ID';
$sortOrder = $_GET['sortOrder'] ?? 'ASC';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 10; // Change as needed

// Retrieve the promotion list from the session
$voucherList = $voucherDA->getAllVouchersFiltered($searchBy, $sortBy, $sortOrder, $page, $itemsPerPage);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WOWPET | Manage Voucher</title>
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
            <?php if (!empty($voucherList)): ?>
            <div class="table-container">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <td>Voucher ID</td>
                                <td>Description</td>
                                <td>Discount</td>
                                <td>Limited Price</td>
                                <td>Point Required</td>
                                <td>Created By</td>
                                <td>Status</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($voucherList as $voucher): ?>
                            <tr>
                                <td>
                                    <a href="voucherProfile.php?id=<?= htmlspecialchars($voucher['voucher_id']) ?>" class="tableHref">
                                        <?= htmlspecialchars($voucher['voucher_id']) ?>
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($voucher['description']) ?></td>
                                <td><?= htmlspecialchars($voucher['discountPercent']) ?>%</td>
                                <td>RM <?= htmlspecialchars($voucher['limitedPrice']) ?></td>
                                <td><?= htmlspecialchars($voucher['points_required']) ?> points</td>
                                <td><?= htmlspecialchars($voucher['created_by']) ?></td>
                                <?php if ($voucher['status']): ?>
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
                        $totalPromotions = $voucherDA->getTotalVouchers($searchBy); // Implement this method to get the total count of promotions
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
            <p>No voucher records found.</p>
            <?php endif; ?>
        </section>
    </div>

    <script src="../../assets/js/adminDarkMode.js"></script>
</body>
</html>
