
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
require_once(__DIR__ . '/../../includes/database/VouchersDA.php');
require_once(__DIR__ . '/../../includes/database/userDA.php');
require_once(__DIR__ . '/../../includes/helper/buttonHelper.php');

// require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');
//$user in header, so this php need put under header.php;   $user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
// checkIsLogin($user);
$userDA = new UserDA();
$user_id = $user['id'] ?? 'please login';

if($user_id != 'please login'){
    //reload user member point
    $user = $_SESSION['user'];
}
$voucherDA = new VoucherDA();

// Get search, sort, and page parameters from the form submission or set defaults
$searchBy = $_GET['searchBy'] ?? '';
$sortBy = $_GET['sortBy'] ?? 'voucher_id';
$sortOrder = $_GET['sortOrder'] ?? 'ASC';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 5; // Change as needed

if(!$user){
    $userPoints = 0;
}
else{
    $userPoints = $user['memberPoint'];
}

// Call the function to get all products based on parameters
$vouchers = $voucherDA->getAllActiveVouchersFiltered($searchBy, $sortBy, $sortOrder, $page, $itemsPerPage);

?>

<body class="productListBody">

    <section>
        <div class="mid_section" id="mid_section">
            <!-- Pagination -->
            <div class="pagination">
                Page:
                <?php
                $totalVouchers = $voucherDA->getTotalVouchers($searchBy); // Implement this method to get the total count of products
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
                <?= renderButton("Member Points: {$userPoints} Points", "redeemButton", false); ?>
            </div>
            <div class="voucher_container">
                <?php if (!empty($vouchers)) { ?>
                    <?php foreach ($vouchers as $voucher): ?>
                        <div class="buyVoucherRow">
                            <div class="voucher">
                                <div class="voucher-left">
                                    <?= $voucher['voucher_id'] ?>
                                </div>
                                <div class="voucher-middle">
                                    <div class="voucher-middle-top">
                                        <?= $voucher['description'] ?></br>
                                        Limited At RM <?= $voucher['limitedPrice'] ?>
                                    </div>
                                    <div class="voucher-middle-bottom">
                                        Points Required: <?= $voucher['points_required'] ?>
                                    </div>
                                </div>
                            </div>
                            <?php if($userPoints >= $voucher['points_required']) { ?>
                                <a class="noUnderline claim-voucher" href="/controllers/claimVoucherController.php?voucher_id=<?= $voucher['voucher_id'] ?>" target="_blank" data-user-points="<?= $userPoints ?>" data-points-required="<?= $voucher['points_required'] ?>">
                                <div class="voucher-right rbClickable" data-voucher-id="<?= $voucher['voucher_id'] ?>">
                                    Redeem Now!
                                </div>
                                </a>
                            <?php } else { ?>
                                <div class="voucher-right-lock" data-voucher-id="<?= $voucher['voucher_id'] ?>">
                                    Not Enough Points!
                                </div>
                            <?php }?>
                        </div>
                    <?php endforeach; ?>
                <?php } else { ?>
                    <p>No vouchers available.</p>
                <?php } ?>
            </div>
        </div>


    </section>

</body>

</html>