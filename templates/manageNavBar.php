<?php

// Assign user data to variables with fallback defaults
$staffStatus = $user['status'] ?? '';
$staffPosition = $user['position'] ?? '';

// Get the current request URI for active link highlighting
$currentUri = $_SERVER['REQUEST_URI'];

$baseFileName = (parse_url($currentUri, PHP_URL_PATH));
// xxx/promoProfile.php?success=1   -> PHP_URL_PATH xxx/profile.php

?>

<nav>
    <!-- top nav bar -->
    <?php include (__DIR__ . '/manageTopNavBar.php');?>
    <!-- left side bar -->
    <div class="sidebar">
        <div class="logo">
            <?php if ($staffPosition == 'Manager'): ?>
                <span class="logo-name">Manager Page</span>
            <?php else: ?>
                <span class="logo-name">Staff Page</span>
            <?php endif; ?>
        </div>

        <div class="sidebar-content">
            <div class="sidebar-content-nav">
                <ul class="lists">
                    <?php if ($staffStatus != 'Unset'): ?>
                        <li class="list <?= strpos($currentUri, 'staffHome.php') !== false ? 'active' : '' ?>" data-content="AdminHome">
                            <a href="staffHome.php" class="nav-link">
                                <i class="bx bx-home-alt icon"></i>
                                <span class="link">Home</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($staffPosition == 'Manager'): ?>
                        <li class="list <?= (strpos($currentUri, 'manageStaff.php') !== false || strpos($currentUri, 'addStaff.php') !== false || strpos($currentUri, 'registerStaffSuccessful.php') !== false) ? 'active' : '' ?>" data-content="manageStaff">
                            <a href="manageStaff.php" class="nav-link">
                                <i class="bx bx-group icon"></i>
                                <span class="link">Manage Staff</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($staffStatus != 'Unset'): ?>
                        <li class="list <?= (strpos($currentUri, 'manageCustomer.php') !== false || strpos($currentUri, 'addCustomer.php') !== false) ? 'active' : '' ?>" data-content="manageCustomer">
                            <a href="manageCustomer.php" class="nav-link">
                                <i class="bx bx-archive icon"></i>
                                <span class="link">Manage Customer</span>
                            </a>
                        </li>
                        <li class="list <?= (strpos($currentUri, 'manageProduct.php') !== false || strpos($currentUri, 'addProduct.php') !== false || strpos($currentUri, 'productProfile.php') !== false || strpos($currentUri, 'productProfilePic.php') !== false) ? 'active' : '' ?>" data-content="manageProduct">
                            <a href="manageProduct.php" class="nav-link">
                                <i class="bx bx-store icon"></i>
                                <span class="link">Manage Product</span>
                            </a>
                        </li>
                        <li class="list <?= (strpos($currentUri, 'manageCategory.php') !== false || strpos($currentUri, 'addCategory.php') !== false || strpos($currentUri, 'categoryProfile.php') !== false) ? 'active' : '' ?>" data-content="manageCategory">
                            <a href="manageCategory.php" class="nav-link">
                                <i class="bx bx-store icon"></i>
                                <span class="link">Manage Category</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($staffPosition === "Manager"): ?>
                                <?php
                                    $baseFileName = (parse_url($currentUri, PHP_URL_PATH));
                                    // xxx/promoProfile.php?success=1   -> PHP_URL_PATH xxx/profile.php
                                ?>
                        <li class="list <?= (strpos($baseFileName, 'managePromotion.php') !== false || strpos($baseFileName, 'promoProfile.php') !== false || strpos($baseFileName, 'addPromotion.php') !== false) ? 'active' : '' ?>" data-content="promotion">
                            <a href="managePromotion.php" class="nav-link">
                                <i class="bx bx-gift icon"></i>
                                <span class="link">Promotion</span>
                            </a>
                        </li>
                        <li class="list <?= (strpos($baseFileName, 'manageVoucher.php') !== false || strpos($baseFileName, 'addVoucher.php') !== false|| strpos($baseFileName, 'voucherProfile.php') !== false) ? 'active' : '' ?>" data-content="voucher">
                            <a href="manageVoucher.php" class="nav-link">
                                <i class="bx bx-gift icon"></i>
                                <span class="link">Voucher</span>
                            </a>
                        </li>

                        <li class="list <?= strpos($currentUri, 'orderListing.php') !== false ? 'active' : '' ?>" data-content="orderListing">
                            <a href="orderListing.php" class="nav-link">
                                <i class="bx bx-file icon"></i>
                                <span class="link">Order Listing</span>
                            </a>
                        </li>

                        <li class="list <?= strpos($currentUri, 'salesReport.php') !== false ? 'active' : '' ?>" data-content="salesReport">
                            <a href="salesReport.php" class="nav-link">
                                <i class="bx bx-line-chart icon"></i>
                                <span class="link">Sales Report</span>
                            </a>
                        </li>

                        <li class="list <?= strpos($currentUri, 'pieChart.php') !== false ? 'active' : '' ?>" data-content="pieCchart">
                            <a href="pieChart.php" class="nav-link">
                                <i class="bx bx-line-chart icon"></i>
                                <span class="link">Order Status Report</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="list <?= strpos($currentUri, 'staffEditProfile.php') !== false ? 'active' : '' ?>" data-content="staffEditProfile">
                        <a href="staffEditProfile.php" class="nav-link">
                            <i class="bx bx-wrench icon"></i>
                            <span class="link">Edit Profile</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="bottom-content">
                <div>
                    <div class="darkBtnHolder">
                        <img src="../../assets/images/light.png" id="lightIcon" class="dark-icon">
                        <img src="../../assets/images/moon.png" id="moonIcon" class="dark-icon">

                        <div class="darkButton darkBtn" id="darkSwitch">
                            <div class="darkCircle darkBtn" id="darkCircle"></div>
                        </div>
                    </div>
                </div>
                <li class="list" data-content="logout">
                    <a href="/controllers/logoutController.php" class="nav-link">
                        <i class="bx bx-log-out icon"></i>
                        <span class="link">Logout</span>
                    </a>
                </li>
            </div>
        </div>
    </div>
</nav>

<script>
    //var adminSettingWindow = null; // Variable to store the reference to the adminSetting window
    const button = document.getElementById('darkSwitch');
    const circle = document.getElementById('darkCircle');
    const body = document.body;
    var darkMode = localStorage.getItem('darkMode');

    if (darkMode === null) {
        darkMode = false;
    } else {
        // Parse the dark mode preference as a boolean
        darkMode = darkMode === 'true';
    }

    // Add an event listener for the DOMContentLoaded event
    document.addEventListener('DOMContentLoaded', function () {
        // Your code here
        var darkMode = localStorage.getItem('darkMode');
        var button = document.getElementById('darkSwitch');
        var circle = document.getElementById('darkCircle');
        var body = document.body;

        if (darkMode !== null) {
            if (darkMode === 'true') {
                circle.style.left = 'calc(100% - 25px)';
                circle.style.background = 'black';
                button.style.background = 'white';
                body.style.background = '#1a1a1a';
                body.style.color = 'white';
            } else {
                circle.style.left = '5px';
                circle.style.background = 'white';
                button.style.background = 'black';
                body.style.background = '#e3f2fd';
                body.style.color = 'black';
            }
        }
    });


    button.addEventListener('click', () => {
        darkMode = !darkMode;
        if (darkMode) {
            circle.style.left = 'calc(100% - 25px)';
            circle.style.background = 'black';
            button.style.background = 'white';

            body.style.background = '#1a1a1a';
            body.style.color = 'white';

            // Save the dark mode preference in local storage
            localStorage.setItem('darkMode', true);
            //console.log('Dark mode enabled. Value in localStorage:', localStorage.getItem('darkMode'));
            
            document.body.classList.add('dark-mode');

            var elementsToAddDarkMode = document.querySelectorAll('nav, nav .sidebar, .logo .logo-name, #addCustForm, #addCustCardBody, #addCustContainer, #addStaffForm, #addCustCardBody, #editStaffForm, #regStaffSuccessBox, #addItemForm, #addItemCardBody, #addItemContainer, #itemProfileForm, #itemProfileCardBody, #itemProfileContainer');
            elementsToAddDarkMode.forEach(function (element) {
                element.classList.add('dark-mode');
            });

            var elementToAddWhiteWord = document.querySelectorAll('.nav-link .link, .nav-link .icon');
            elementToAddWhiteWord.forEach(function (element) {
                element.classList.add('white-word');
            });

            //TABLE
            // Add border styles when dark mode is true
            var nav = document.querySelector('nav');
            nav.style.borderBottom = '2px solid darkgray';
            var sidebar = document.querySelector('nav .sidebar');
            sidebar.style.borderRight = '2px solid darkgray';

            // Modify the CSS selector for thead td in dark mode
            var tableHeaderCells = document.querySelectorAll('table, #addStaffPage');
            tableHeaderCells.forEach(function (cell) {
                cell.classList.add('dark-mode');
            });

        } else {
            circle.style.left = '5px';
            circle.style.background = 'white';
            button.style.background = 'black';

            body.style.background = '#e3f2fd';
            body.style.color = 'black';

            // Save the dark mode preference in local storage
            localStorage.setItem('darkMode', false);
            //console.log('Dark mode disabled. Value in localStorage:', localStorage.getItem('darkMode'));
            
            document.body.classList.remove('dark-mode');

            var elementsToAddDarkMode = document.querySelectorAll('nav, nav .sidebar, .logo .logo-name, #addCustForm, #addCustCardBody, #addCustContainer, #addStaffForm, #addCustCardBody, #editStaffForm, #regStaffSuccessBox, #addItemForm, #addItemCardBody, #addItemContainer, #itemProfileForm, #itemProfileCardBody, #itemProfileContainer');
            elementsToAddDarkMode.forEach(function (element) {
                element.classList.remove('dark-mode');
            });

            var elementToAddWhiteWord = document.querySelectorAll('.nav-link .link, .nav-link .icon');
            elementToAddWhiteWord.forEach(function (element) {
                element.classList.remove('white-word');
            });

            //TABLE
            // Remove border styles when dark mode is false
            var nav = document.querySelector('nav');
            nav.style.borderBottom = '';
            var sidebar = document.querySelector('nav .sidebar');
            sidebar.style.borderRight = '';

            // Modify the CSS selector for thead td in dark mode
            var tableHeaderCells = document.querySelectorAll('table, #staffEditProfilePage');
            tableHeaderCells.forEach(function (cell) {
                cell.classList.remove('dark-mode');
            });
        }
    });
</script>