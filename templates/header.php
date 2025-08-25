<?php
session_start();

require_once(__DIR__ . '/../includes/database/userDA.php');
require_once(__DIR__ . '/../includes/database/cartDA.php');
require_once(__DIR__ . '/../includes/database/cartLineDA.php');


$cartDA = new CartDA(); // Initialize CartDA
$cartLineDA = new cartLineDA();

// Retrieve account and promotion from the session
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
$firstName = "";
$lastName = "";
$cartItemCount = 0;

if ($user) {
    $firstName = $user['firstName'];
    $lastName = $user['lastName'];

    $cart = $cartDA->getCartByAccountId($user['id']);
    if ($cart) {
        $cartItemCount = $cartLineDA->getCartLineCountByCartId($cart['cart_id']);
    }
}
$profilePic = $user['profile_file_path'] ?? "";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="/assets/css/home_nav.css" />
    <!-- <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" crossorigin="anonymous"></script> -->
    <link rel="icon" type="image/png" href="/assets/images/logo3.png" />
</head>

<body>
    <header>
        <nav class="headerNavBar">
            <a class="headerLogo" href="/"><img src="/assets/images/logo.png" alt="Logo"></a>
            <div class="headerCollapse" id="customNavbarContent">
                <ul class="headerNavLeft">
                    <li class="headerNavItem active"><a class="headerNavLink" href="/">Home</a></li>
                    <li class="headerNavItem active"><a class="headerNavLink" href="/views/product/productList.php">Product</a></li>
                    <?php if (!$user || $user['id'] > 1) { ?>
                        <li class="headerNavItem active"><a class="headerNavLink" href="/views/voucher/voucher.php">Your Voucher</a></li>
                    <?php } ?>
                    <li class="headerNavItem" id="searchFieldLi">
                        <form class="headerForm">
                        </form>
                    </li>
                </ul>
                <ul class="headerNavRight">
                    <?php if (!$user || $user['id'] < 1): ?>
                        <li class="headerNavItem"><a class="headerNavLink" href="/views/auth/login.php">Login</a></li>
                        <!-- <li class="headerNavItem"><a class="headerNavLink" href="/views/auth/verify_gmail.php">Register</a></li> -->
                    <?php else: ?>
                        <li class="headerNavItem">
                            <div class="userInfo">
                                <div class="username">

                                    <a class="headerNavLink" href="/views/user/profile.php"><?= htmlspecialchars($user['lastName']) ?> <?= htmlspecialchars($user['firstName']) ?></a>

                                </div>
                                <div class="profilePic">

                                    <img src="<?= $profilePic ? $profilePic : "/assets/images/empty-profile.png" ?>">

                                </div>
                            </div>
                        </li>
                        <li class="headerNavItem"><a class="headerNavLink headerLogoutBtn" href="/controllers/logoutController.php">Logout</a></li>
                    <?php endif; ?>
                    <li class="headerNavItem">
                        <a class="headerNavLink" href="/views/cart/cart.php" ?>
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="currentColor" class="bi bi-cart" viewBox="0 0 16 16">
                                <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                            </svg>
                            <?= $cartItemCount ?>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
</body>

</html>

