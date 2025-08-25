
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voucher</title>
    <link rel="stylesheet" href="/assets/css/productList.css">
    <link rel="stylesheet" href="/assets/css/voucher.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/assets/js/clickShow.js" type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/assets/js/confirmVoucherMessage.js"></script>
</head>

<?php include "../../templates/header.php"; ?>

<?php
require_once(__DIR__ . '/../../includes/database/userVoucherDA.php');
require_once(__DIR__ . '/../../includes/helper/buttonHelper.php');


$user_id = $user['id'] ?? 'please login';
$userVoucherDA = new UserVoucherDA();

// Get search, sort, and page parameters from the form submission or set defaults
$searchBy = $_GET['searchBy'] ?? '';
$sortBy = $_GET['sortBy'] ?? 'expiry_date';
$sortOrder = $_GET['sortOrder'] ?? 'ASC';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 5; // Change as needed


// Call the function to get all products based on parameters
$vouchers = $userVoucherDA->getAllUserVouchersFiltered(0, $searchBy, $sortBy, $sortOrder, $page, $itemsPerPage, $user_id);

?>

<body class="productListBody">

    <section>
        <div class="mid_section" id="mid_section">
            <!-- Pagination -->
            <div class="pagination">
                Page:
                <?php
                if($user_id != 'please login'){
                    $totalVouchers = $userVoucherDA->getTotalUserVouchers($searchBy, $user_id , 0); // Implement this method to get the total count of products
                }
                else{
                    $totalVouchers = 1; //to display page 1
                }
                $totalPages = ceil($totalVouchers / $itemsPerPage);

                for ($i = 1; $i <= $totalPages; $i++) { ?>
                    <span> | </span>
                    <a href="?searchBy=<?php echo htmlspecialchars($searchBy) ?>&sortBy=<?php echo htmlspecialchars($sortBy) ?>&sortOrder=<?php echo htmlspecialchars($sortOrder) ?>&page=<?php echo $i; ?>" class="tableHref"><?php echo $i; ?></a>
                <?php
                }
                ?>
                <span> | </span>
            </div>
            
            <!-- Search and Sort Form -->
            <form method="GET" action="" class="search-form">
                <input type="text" class="form-control" name="searchBy" placeholder="Search all fields" value="<?= htmlspecialchars($searchBy) ?>">
                <select name="sortBy" class="form-select">
                    <option value="expiredDate" <?= $sortBy === 'expiredDate' ? 'selected' : '' ?>>expired Date</option>
                    <option value="name" <?= $sortBy === 'name' ? 'selected' : '' ?>>voucher name</option>
                    <option value="description" <?= $sortBy === 'description' ? 'selected' : '' ?>>voucher description</option>
                    <option value="limitedPrice" <?= $sortBy === 'limitedPrice' ? 'selected' : '' ?>>limited Price</option>
                </select>
                <select name="sortOrder" class="form-select">
                    <option value="ASC" <?= $sortOrder === 'ASC' ? 'selected' : '' ?>>Ascending</option>
                    <option value="DESC" <?= $sortOrder === 'DESC' ? 'selected' : '' ?>>Descending</option>
                </select>
                <button type="submit" class="btn btn-primary">Search & Sort</button>
            </form>

        </div>

        <div class="bottom_section">
            <div class="voucherRow">
                <div class="voucherTitle">Your Voucher</div>
                <form action="claimVoucher.php" method="POST">
                    <?php if(!$user){ 
                        echo renderButton("Claim More Voucher", "redeemButton", false);
                    } else {
                        echo renderButton("Claim More Voucher", "redeemButton rbClickable", true);
                    } ?>
                </form>
            </div>
            <div class="voucher_container">
                
                <?php if (!empty($vouchers)) { ?>
                    
                    <?php foreach ($vouchers as $voucher): ?>
                        <div class="buyVoucherRow">
                            <div class="voucher">
                                <div class="voucher-left">
                                    <?= $voucher['user_voucher_id'] ?>
                                </div>
                                <div class="voucher-middle">
                                    <div class="voucher-middle-top">
                                        <!-- Add voucher name and details here -->
                                        <?= $voucher['description'] ?></br>
                                        Limited At RM <?= $voucher['limitedPrice'] ?>
                                    </div>
                                    <div class="voucher-middle-bottom">
                                        <!-- Add expiration date here -->
                                        Expires on: <?= $voucher['expiry_date'] ?>
                                    </div>
                                </div>
                            </div>
                            <?php
                            date_default_timezone_set('Asia/Kuala_Lumpur');
                            $todayDate = date("Y-m-d");
                            if($voucher['expiry_date'] <= $todayDate) { ?>
                                <a class="noUnderline delete-voucher" href="/controllers/removeUserVoucherController.php?userVoucherid=<?= $voucher['user_voucher_id'] ?>" target="_blank">
                                <div class="rbClickable deleteVoucherColor" data-voucher-id="<?= $voucher['voucher_id'] ?>">
                                    Voucher Expired
                                </div>
                                </a>
                            <?php } ?>
                        </div>
                    <?php endforeach; ?>
                <?php } else { ?>
                    
                    <?php if($user_id == 'please login') { ?>
                        <p>Please log in to access your vouchers.</p>
                    <?php } else { ?>
                        <p>No vouchers found.</p>
                    <?php } ?>
                    
                <?php } ?>
            </div>
        </div>

    </section>

</body>

</html>