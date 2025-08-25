    <!-- top nav bar, filter button -->
    <!-- Manage Customer -->
    <?php if (str_ends_with($baseFileName, "manageCustomer.php")) { ?>
        <?php include(__DIR__ . '/statusFilter.php'); ?>
        <div class="manageHead">
            <a href="addCustomer.php" class="nav-link">
                <i class="bx bx-plus-circle icon"></i>
                <span class="link">Add Customer</span>
            </a>
        </div>
    <?php } else if (str_ends_with($baseFileName, "addCustomer.php")) { ?>
        <div class="manageHead">
            <a href="manageCustomer.php" class="nav-link">
                <i class="bx bx-chevron-left icon"></i>
                <span class="link">Back</span>
            </a>
        </div>
    <?php } ?>

    <!-- Manage Staff -->
    <?php if (str_ends_with($baseFileName, "manageStaff.php")) { ?>
        <?php include(__DIR__ . '/statusFilter.php'); ?>
        <div class="manageHead">
            <a href="addStaff.php" class="nav-link">
                <i class="bx bx-plus-circle icon"></i>
                <span class="link">Add Staff</span>
            </a>
        </div>
    <?php } else if (str_ends_with($baseFileName, "addStaff.php")) { ?>
        <div class="manageHead">
            <a href="manageStaff.php" class="nav-link">
                <i class="bx bx-chevron-left icon"></i>
                <span class="link">Back</span>
            </a>
        </div>
    <?php } ?>

    <!-- Manage Promotion -->
    <?php if (str_ends_with($baseFileName, "managePromotion.php")) { ?>
        <?php include(__DIR__ . '/statusFilter.php'); ?>
        <div class="manageHead">
            <a href="addPromotion.php" class="nav-link">
                <i class="bx bx-plus-circle icon"></i>
                <span class="link">Add Promotion</span>
            </a>
        </div>
    <?php } else if (str_ends_with($baseFileName, "promoProfile.php") || str_ends_with($baseFileName, "addPromotion.php")) { ?>
        <div class="manageHead">
            <a href="managePromotion.php" class="nav-link">
                <i class="bx bx-chevron-left icon"></i>
                <span class="link">Back</span>
            </a>
        </div>
    <?php } ?>

    <!-- Manage Promotion -->
    <?php if (str_ends_with($baseFileName, "manageVoucher.php")) { ?>
        <?php include(__DIR__ . '/statusFilter.php'); ?>
        <div class="manageHead">
            <a href="addVoucher.php" class="nav-link">
                <i class="bx bx-plus-circle icon"></i>
                <span class="link">Add Voucher</span>
            </a>
        </div>
    <?php } else if (str_ends_with($baseFileName, "voucherProfile.php") || str_ends_with($baseFileName, "addVoucher.php")) { ?>
        <div class="manageHead">
            <a href="manageVoucher.php" class="nav-link">
                <i class="bx bx-chevron-left icon"></i>
                <span class="link">Back</span>
            </a>
        </div>
    <?php } ?>

    <!-- Manage Product -->
    <?php if (str_ends_with($baseFileName, "manageProduct.php")) { ?>
        <?php include(__DIR__ . '/statusFilter.php'); ?>


        <?php
        require_once(__DIR__ . '/../includes/database/productDA.php');
        // Get search, sort, and page parameters from the form submission or set defaults
        $searchBy = $_GET['searchBy'] ?? '';
        $sortBy = $_GET['sortBy'] ?? 'productID';
        $sortOrder = $_GET['sortOrder'] ?? 'ASC';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $itemsPerPage = 10; // Change as needed

        // Call the function to get all products based on parameters
        $lowInStockProducts = $productDA->getAllProducts($searchBy, $sortBy, $sortOrder, $page, $itemsPerPage);

        // Count low stock products
        $lowStockCount = 0;
        foreach ($lowInStockProducts as $lowInStockProduct) {
            if ($lowInStockProduct['STOCKQTY'] < 100) {
                $lowStockCount++;
            }
        }
        ?>
        <link rel="stylesheet" href="/assets/css/notification.css" />
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="/assets/js/productNotification.js"></script>

        <div class="notification_wrapper">
            <img src="/assets/images/bell.png" width="25" height="25" class="notification_icon">
            <?php if ($lowStockCount > 0): ?>
                <span class="notification_count"><?= $lowStockCount ?></span>
            <?php endif; ?>
        </div>
        <div class="notifications_container">
            <?php foreach ($lowInStockProducts as $lowInStockProduct) {
                if ($lowInStockProduct['STOCKQTY'] < 100) {
            ?>
                    <div class="eachNotificationWrapper">
                        <img src="/assets/images/warning.png" width="25" height="25">&nbsp; Product ID: &nbsp;<a href="/views/admin/productProfile.php?id=<?= $lowInStockProduct['productID'] ?>"><?= $lowInStockProduct['productID'] ?><a>&nbsp; is low in stock!
                    </div>
            <?php }
            } ?>
        </div>


        <div class="manageHead">
            <a href="addProduct.php" class="nav-link">
                <i class="bx bx-plus-circle icon"></i>
                <span class="link">Add Product</span>
            </a>
        </div>



    <?php } else if (str_ends_with($baseFileName, "addProduct.php")) { ?>
        <div class="manageHead">
            <a href="manageProduct.php" class="nav-link">
                <i class="bx bx-chevron-left icon"></i>
                <span class="link">Back</span>
            </a>
        </div>

    <?php } else if (str_ends_with($baseFileName, "productProfilePic.php")) { ?>
        <div class="manageHead">
            <a href="manageProduct.php" class="nav-link">
                <i class="bx bx-chevron-left icon"></i>
                <span class="link">Back</span>
            </a>
        </div>

    <?php } else if (str_ends_with($baseFileName, "productProfile.php")) { ?>
        <div class="manageHead">
            <a href="manageProduct.php" class="nav-link">
                <i class="bx bx-chevron-left icon"></i>
                <span class="link">Back</span>
            </a>
        </div>
    <?php } ?>

    <!-- Manage Category -->
    <?php if (str_ends_with($baseFileName, "manageCategory.php")) { ?>
        <?php include(__DIR__ . '/statusFilter.php'); ?>
        <div class="manageHead">
            <a href="addCategory.php" class="nav-link">
                <i class="bx bx-plus-circle icon"></i>
                <span class="link">Add Category</span>
            </a>
        </div>
    <?php } else if (str_ends_with($baseFileName, "addCategory.php")) { ?>
        <div class="manageHead">
            <a href="manageCategory.php" class="nav-link">
                <i class="bx bx-chevron-left icon"></i>
                <span class="link">Back</span>
            </a>
        </div>
    <?php } ?>

    <!-- Sales Record -->
    <?php if (str_ends_with($baseFileName, "orderListing.php")) { ?>
        <?php include(__DIR__ . '/statusFilter.php'); ?>
    <?php } ?>

    <!-- Manage Customer Order -->
    <?php if (str_ends_with($baseFileName, "manageCustomerOrder.php")) { ?>
        <?php include(__DIR__ . '/statusFilter.php'); ?>
    <?php } elseif (str_ends_with($baseFileName, "orderProfile.php") && $userPosition === "Staff") { ?>
        <div class="manageHead">
            <a href="manageCustomerOrder.php" class="nav-link">
                <i class="bx bx-chevron-left icon"></i>
                <span class="link">Back</span>
            </a>
        </div>
    <?php } else if (str_ends_with($baseFileName, "orderProfile.php") && $userPosition === "Manager") { ?>
        <div class="manageHead">
            <a href="salesRecords.php" class="nav-link">
                <i class="bx bx-chevron-left icon"></i>
                <span class="link">Back</span>
            </a>
        </div>
    <?php } ?>

    <!-- Sales Report -->
    <?php if (str_ends_with($baseFileName, "salesReport.php")) { ?>
        <?php include(__DIR__ . '/statusFilter.php'); ?>
    <?php } ?>