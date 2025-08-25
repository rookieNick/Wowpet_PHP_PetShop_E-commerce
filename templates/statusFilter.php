<!-- <form action="../../StatusFilterServlet.php" method="post" id="statusFilterForm"> -->
<div id="statusFilterDiv">
    <?php

    $filterSelection = $_SESSION['filterSelection'] ?? 'null'; //for all
    $startDateStr = $_SESSION['startDateStr'] ?? '';           //for report
    $endDateStr = $_SESSION['endDateStr'] ?? '';               //for report
    $searchItemBy = $_SESSION['searchItemBy'] ?? '';           //for manage Item
    $searchBy = $_GET['searchBy'] ?? '';
    ?>

    <!-- order Listing -->
    <?php if (str_ends_with($baseFileName, "orderListing.php")) { ?>
        <!-- Filter Form -->
        <form method="GET" action="/views/admin/orderListing.php" class="searchForm filter-select">
            <input type="text" name="searchBy" placeholder="Search all fields" class="filter-select" value="<?= htmlspecialchars($searchBy) ?>">
            <select name="sortBy" class="filter-select">
                <option value="ORDERID" <?= $sortBy === 'ORDERID' ? 'selected' : '' ?>>Order ID</option>
                <option value="SHIPPINGADDRESS" <?= $sortBy === 'SHIPPINGADDRESS' ? 'selected' : '' ?>>Shipping Address</option>
                <option value="STATUS" <?= $sortBy === 'STATUS' ? 'selected' : '' ?>>Status</option>
                <option value="ACCOUNTID" <?= $sortBy === 'ACCOUNTID' ? 'selected' : '' ?>>Account ID</option>
                <option value="ORDERDATE" <?= $sortBy === 'ORDERDATE' ? 'selected' : '' ?>>Order Date</option>
                <option value="COMPLETIONDATE" <?= $sortBy === 'COMPLETIONDATE' ? 'selected' : '' ?>>Completion Date</option>
                <option value="TOTALAMOUNT" <?= $sortBy === 'TOTALAMOUNT' ? 'selected' : '' ?>>Total Amount</option>
            </select>
            <select name="sortOrder" class="filter-select">
                <option value="ASC" <?= $sortOrder === 'ASC' ? 'selected' : '' ?>>Ascending</option>
                <option value="DESC" <?= $sortOrder === 'DESC' ? 'selected' : '' ?>>Descending</option>
            </select>
            <button type="submit" class="filter-btn">Search & Sort</button>
        </form>

        <!-- sales reports -->
    <?php } elseif (str_ends_with($baseFileName, "salesReport.php")) { ?>
        <form method="GET" action="/views/admin/salesReport.php" class="searchForm filter-select">
            <label for="startDate" class="filter-label">Start Date:</label>
            <input type="date" id="startDate" name="startDate" class="filter-select" value="<?= !empty($startDate) ? htmlspecialchars($startDate) : '' ?>">

            <label for="endDate" class="filter-label">End Date:</label>
            <input type="date" id="endDate" name="endDate" class="filter-select" value="<?= !empty($endDate) ? htmlspecialchars($endDate) : '' ?>">
                <!-- Hidden fields for pop out msg checking -->
                <input type="hidden" id="startDateStr" value="<?= $startDate ?>">
                <input type="hidden" id="endDateStr" value="<?= $endDate ?>">
            <label for="limitedTo" class="filter-label">Limited To:</label>
            <input type="number" id="limitedTo" name="limitedTo" class="filter-select" value="<?= htmlspecialchars($limitedTo) ?>" min="1" max="100">

            <label for="sortBy" class="filter-label">Order By:</label>
            <select name="sortBy" class="filter-select">
                <option value="TOTALQTY" <?= $sortBy === "TOTALQTY" ? "selected" : "" ?>>Total Qty</option>
                <option value="TOTALORDEREDTIME" <?= $sortBy === "TOTALORDEREDTIME" ? "selected" : "" ?>>Total Ordered Time</option>
                <option value="PRODUCTID" <?= $sortBy === 'PRODUCTID' ? 'selected' : '' ?>>Product ID</option>
                <option value="NAME" <?= $sortBy === 'NAME' ? 'selected' : '' ?>>Name</option>
                <option value="pet_type" <?= $sortBy === 'pet_type' ? 'selected' : '' ?>>Pet Type</option>
                <option value="supplies_type" <?= $sortBy === 'supplies_type' ? 'selected' : '' ?>>Category</option>
            </select>
            <button type="submit" class="filter-btn">Filter</button>
        </form>

        <!-- Manage Product Search and Sort Form -->
    <?php } elseif (str_ends_with($baseFileName, "manageProduct.php")) { ?>
        <form method="GET" action="/views/admin/manageProduct.php" class="searchForm filter-select">
            <input type="text" name="searchBy" placeholder="Search all fields" class="filter-select" value="<?= htmlspecialchars($searchBy) ?>">
            <select name="sortBy" class="filter-select">
                <option value="productID" <?= $sortBy === 'productID' ? 'selected' : '' ?>>Product ID</option>
                <option value="NAME" <?= $sortBy === 'NAME' ? 'selected' : '' ?>>Name</option>
                <option value="UNITPRICE" <?= $sortBy === 'UNITPRICE' ? 'selected' : '' ?>>Price</option>
                <option value="CATEGORYID" <?= $sortBy === 'CATEGORYID' ? 'selected' : '' ?>>Category ID</option>
                <option value="STOCKQTY" <?= $sortBy === 'STOCKQTY' ? 'selected' : '' ?>>Stock Quantity</option>
                <option value="ISACTIVE" <?= $sortBy === 'ISACTIVE' ? 'selected' : '' ?>>Active</option>
                <!-- Add more fields as needed -->
            </select>
            <select name="sortOrder" class="filter-select">
                <option value="ASC" <?= $sortOrder === 'ASC' ? 'selected' : '' ?>>Ascending</option>
                <option value="DESC" <?= $sortOrder === 'DESC' ? 'selected' : '' ?>>Descending</option>
            </select>
            <button type="submit" class="filter-btn">Search & Sort</button>
        </form>

        <!-- Manage Category Search and Sort Form -->
    <?php } elseif (str_ends_with($baseFileName, "manageCategory.php")) { ?>
        <form method="GET" action="/views/admin/manageCategory.php" class="searchForm filter-select">
            <input type="text" name="searchBy" placeholder="Search all fields" class="filter-select" value="<?= htmlspecialchars($searchBy) ?>">
            <select name="sortBy" class="filter-select">
                <option value="categoryID" <?= $sortBy === 'categoryID' ? 'selected' : '' ?>>Category ID</option>
                <option value="pet_type" <?= $sortBy === 'pet_type' ? 'selected' : '' ?>>Pet Type</option>
                <option value="supplies_type" <?= $sortBy === 'supplies_type' ? 'selected' : '' ?>>Supplies Type</option>
                <!-- Add more fields as needed -->
            </select>
            <select name="sortOrder" class="filter-select">
                <option value="ASC" <?= $sortOrder === 'ASC' ? 'selected' : '' ?>>Ascending</option>
                <option value="DESC" <?= $sortOrder === 'DESC' ? 'selected' : '' ?>>Descending</option>
            </select>
            <button type="submit" class="filter-btn">Search & Sort</button>
        </form>

    <!-- Manage Promotion Search and Sort Form -->
    <?php } elseif (str_ends_with($baseFileName, "managePromotion.php")) { ?>
        <form method="GET" action="/views/admin/managePromotion.php" class="searchForm filter-select">
            <input type="text" name="searchBy" placeholder="Search all fields" class="filter-select" value="<?= htmlspecialchars($searchBy) ?>">
            <select name="sortBy" class="filter-select">
                <option value="PROMOTIONID" <?= $sortBy === 'PROMOTIONID' ? 'selected' : '' ?>>promoID</option>
                <option value="Description" <?= $sortBy === 'Description' ? 'selected' : '' ?>>Description</option>
                <option value="Discount" <?= $sortBy === 'Discount' ? 'selected' : '' ?>>Discount</option>
                <option value="ValidDate" <?= $sortBy === 'ValidDate' ? 'selected' : '' ?>>Valid Date</option>
                <option value="Status" <?= $sortBy === 'Status' ? 'selected' : '' ?>>Status</option>
            </select>
            <select name="sortOrder" class="filter-select">
                <option value="ASC" <?= $sortOrder === 'ASC' ? 'selected' : '' ?>>Ascending</option>
                <option value="DESC" <?= $sortOrder === 'DESC' ? 'selected' : '' ?>>Descending</option>
            </select>
            <button type="submit" class="filter-btn">Search & Sort</button>
        </form>

    <!-- Manage Voucher Search and Sort Form -->
    <?php } elseif (str_ends_with($baseFileName, "manageVoucher.php")) { ?>
        <form method="GET" action="/views/admin/manageVoucher.php" class="searchForm filter-select">
            <input type="text" name="searchBy" placeholder="Search all fields" class="filter-select" value="<?= htmlspecialchars($searchBy) ?>">
            <select name="sortBy" class="filter-select">
                <option value="Voucher_Id" <?= $sortBy === 'Voucher_Id' ? 'selected' : '' ?>>VoucherID</option>
                <option value="Description" <?= $sortBy === 'Description' ? 'selected' : '' ?>>Description</option>
                <option value="DiscountPercent" <?= $sortBy === 'DiscountPercent' ? 'selected' : '' ?>>Discount</option>
                <option value="LIMITEDPRICE" <?= $sortBy === 'LIMITEDPRICE' ? 'selected' : '' ?>>Limited Price</option>
                <option value="POINTS_REQUIRED" <?= $sortBy === 'POINTS_REQUIRED' ? 'selected' : '' ?>>Points Required</option>
                <option value="CREATED_BY" <?= $sortBy === 'CREATED_BY' ? 'selected' : '' ?>>Create by</option>
                <option value="Status" <?= $sortBy === 'Status' ? 'selected' : '' ?>>Status</option>
            </select>
            <select name="sortOrder" class="filter-select">
                <option value="ASC" <?= $sortOrder === 'ASC' ? 'selected' : '' ?>>Ascending</option>
                <option value="DESC" <?= $sortOrder === 'DESC' ? 'selected' : '' ?>>Descending</option>
            </select>
            <button type="submit" class="filter-btn">Search & Sort</button>
        </form>

        <!-- manage customer order -->
    <?php } elseif (str_ends_with($baseFileName, "manageCustomerOrder.php")) { ?>
        <label for="statusFilter" class="filter-label">Filter by Status:</label>
        <select id="statusFilterSelection" name="statusFilterSelection" class="filter-select">
            <option value="All" <?= $filterSelection === "All" ? "selected" : "" ?>>All</option>
            <option value="Paid" <?= $filterSelection === "Paid" ? "selected" : "" ?>>Paid</option>
            <option value="Unpaid" <?= $filterSelection === "Unpaid" ? "selected" : "" ?>>Unpaid</option>
        </select>
        <button type="submit" class="filter-btn">Filter</button>

    <!-- Manage Staff Search and Sort Form -->
    <?php } elseif (str_ends_with($baseFileName, "manageStaff.php")) { ?>
        <form method="GET" action="/views/admin/manageStaff.php" class="searchForm filter-select">
            <input type="text" name="searchBy" placeholder="Search all fields" class="filter-select" value="<?= htmlspecialchars($searchBy) ?>">
            <select name="sortBy" class="filter-select">
                <option value="id" <?= $sortBy === 'id' ? 'selected' : '' ?>>Staff ID</option>
                <option value="lastName" <?= $sortBy === 'lastName' ? 'selected' : '' ?>>Name</option>
                <option value="gmail" <?= $sortBy === 'gmail' ? 'selected' : '' ?>>Email</option>
                <option value="phoneNumber" <?= $sortBy === 'phoneNumber' ? 'selected' : '' ?>>Phone Number</option>
                <option value="Gender" <?= $sortBy === 'Gender' ? 'selected' : '' ?>>Gender</option>
                <option value="ic" <?= $sortBy === 'ic' ? 'selected' : '' ?>>IC</option>
                <option value="username" <?= $sortBy === 'username' ? 'selected' : '' ?>>Username</option>
                <option value="status" <?= $sortBy === 'status' ? 'selected' : '' ?>>Status</option>
            </select>
            <select name="sortOrder" class="filter-select">
                <option value="ASC" <?= $sortOrder === 'ASC' ? 'selected' : '' ?>>Ascending</option>
                <option value="DESC" <?= $sortOrder === 'DESC' ? 'selected' : '' ?>>Descending</option>
            </select>
            <button type="submit" class="filter-btn">Search & Sort</button>
        </form>

    <!-- Manage Customer Search and Sort Form -->
    <?php } elseif (str_ends_with($baseFileName, "manageCustomer.php")) { ?>
        <form method="GET" action="/views/admin/manageCustomer.php" class="searchForm filter-select">
            <input type="text" name="searchBy" placeholder="Search all fields" class="filter-select" value="<?= htmlspecialchars($searchBy) ?>">
            <select name="sortBy" class="filter-select">
                <option value="id" <?= $sortBy === 'id' ? 'selected' : '' ?>>Customer ID</option>
                <option value="lastName" <?= $sortBy === 'lastName' ? 'selected' : '' ?>>Name</option>
                <option value="gmail" <?= $sortBy === 'gmail' ? 'selected' : '' ?>>Email</option>
                <option value="phoneNumber" <?= $sortBy === 'phoneNumber' ? 'selected' : '' ?>>Phone Number</option>
                <option value="Gender" <?= $sortBy === 'Gender' ? 'selected' : '' ?>>Gender</option>
                <option value="address" <?= $sortBy === 'address' ? 'selected' : '' ?>>Address</option>
                <option value="ic" <?= $sortBy === 'ic' ? 'selected' : '' ?>>IC</option>
                <option value="username" <?= $sortBy === 'username' ? 'selected' : '' ?>>Username</option>
                <option value="status" <?= $sortBy === 'status' ? 'selected' : '' ?>>Status</option>
                <option value="Wallet" <?= $sortBy === 'Wallet' ? 'selected' : '' ?>>Wallet</option>
            </select>
            <select name="sortOrder" class="filter-select">
                <option value="ASC" <?= $sortOrder === 'ASC' ? 'selected' : '' ?>>Ascending</option>
                <option value="DESC" <?= $sortOrder === 'DESC' ? 'selected' : '' ?>>Descending</option>
            </select>
            <button type="submit" class="filter-btn">Search & Sort</button>
        </form>
<?php } ?>

<?php
$tableType = match (true) {
    str_ends_with($baseFileName, "manageCustomer.php") => "Customer",
    str_ends_with($baseFileName, "manageStaff.php") => "Staff",
    str_ends_with($baseFileName, "manageItem.php") => "Item",
    str_ends_with($baseFileName, "orderListing.php") => "salesRecords",
    str_ends_with($baseFileName, "salesReport.php") => "salesReport",
    str_ends_with($baseFileName, "manageCustomerOrder.php") => "customerOrder",
    default => "",
};
?>

<?php if ($tableType) { ?>
    <input type="hidden" name="tableType" value="<?= htmlspecialchars($tableType) ?>">
<?php } ?>


</div>
<!-- </form> -->
<script src="../../assets/js/statusFilter.js"></script>