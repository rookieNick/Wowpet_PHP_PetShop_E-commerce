<?php
session_start();
require_once(__DIR__ . '/../../includes/database/orderDA.php');
require_once(__DIR__ . '/../../includes/database/orderLineDA.php');
require_once(__DIR__ . '/../../includes/database/productDA.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');

// Simulating logged-in user account ID for testing
//$accountId = $_SESSION['user']['id']; // Replace with dynamic account fetching logic

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsManager($user);

// Define SST rate and shipping fee (these values should be retrieved from configuration or DB)
$sstRate = 0.06; // Example 6% SST
$shippingFee = 25.00; // Example shipping fee
$paid = false;
// Optional filters (you can add more filters as needed)
$filters = [];
if (isset($_GET['status'])) {
    $filters['status'] = htmlspecialchars($_GET['status']); // Sanitize status filter
}

$orderDA = new OrderDA();
$orderLineDA = new OrderLineDA();
$productDA = new ProductDA();

// Get search, sort, and page parameters from the form submission or set defaults
$searchBy = isset($_GET['searchBy']) ? htmlspecialchars($_GET['searchBy']) : ''; // Sanitize searchBy
$sortBy = isset($_GET['sortBy']) ? htmlspecialchars($_GET['sortBy']) : 'ORDERID'; // Sanitize sortBy
$sortOrder = isset($_GET['sortOrder']) ? htmlspecialchars($_GET['sortOrder']) : 'ASC'; // Sanitize sortOrder
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Ensure page is an integer
$itemsPerPage = 10;  // Number of items per page

// Ensure the page is within valid bounds
$page = max(1, min($page, 100)); // Example: limit pages to 100

// Fetch orders
$orderList = $orderDA->getAllOrder($searchBy, $sortBy, $sortOrder, $page, $itemsPerPage);
$ordersGrouped = []; // Initialize the array for grouped orders

if ($orderList) {
    foreach ($orderList as $order) {
        $orderId = $order['ORDERID'];
        $status = $order['STATUS'];
        $totalAmount = $order['TOTALAMOUNT'];


        // Initialize subtotal for the specific order
        $subtotal = 0;

        // Fetch order line details for the current order ID
        $orderLineDetails = $orderLineDA->getOrderLineByOrderId($orderId);
        foreach ($orderLineDetails as $orderLine) {
            $productID = $orderLine['PRODUCTID'];
            $productQty = $orderLine['PRODUCTQTY'];

            $product = $productDA->getProductById($productID);
            $productPrice = $product['UNITPRICE'];
            $subtotal += ($productPrice * $productQty);
        }

        // Calculate SST for the subtotal
        $sstAmount = round($subtotal * $sstRate, 2);
        
        // // Adjust total amount calculation based on the order status
        // if ($status == "UNPAID" ||!$paid) {
        //     // If the order is unpaid, calculate total manually
        //     $totalAmount = round($subtotal + $sstAmount + $shippingFee, 2);
        // } else {
        //     // For other statuses (PAID, etc.), use the amount from the database
        //     $totalAmount = round($totalAmount, 2); // Round if necessary
        // }

        // Assign grouped data for the order
        $ordersGrouped[$orderId] = [
            'details' => [
                'shippingAddress' => $order['SHIPPINGADDRESS'] ?? 'N/A',
                'status' => $status,
                'totalAmount' => $totalAmount,
                'orderDate' => $order['ORDERDATE'],
                'completionDate' => $order['COMPLETIONDATE'] ?? 'N/A',
            ],
        ];
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Order History</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />
    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
    <link rel="stylesheet" href="../../assets/css/adminTable.css" />
    <link rel="stylesheet" href="../../assets/css/orderListing.css" />
    <!-- Boxicons CSS -->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
</head>
<body id="orderHistoryPage">
    <?php include(__DIR__ . '/../../templates/manageNavBar.php'); ?>

    <div class="body-content">
        <section class="content">
            <div class="table-container">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <td>Order ID</td>
                                <td>Shipping Address</td>
                                <td>Status</td>
                                <td>Order Date</td>
                                <td>Completion Date</td>
                                <td>Total Payment</td>
                                <td>Actions</td>
                            </tr>
                        </thead>
                        <?php if (!empty($orderList)): ?>
                            <?php foreach ($ordersGrouped as $orderId => $orderData): ?>
                                <tr>
                                    <td><a href="orderDetailsAdmin.php?orderId=<?= urlencode($orderId) ?>" class="tableHref"><?= htmlspecialchars($orderId) ?></a></td>
                                    <td><?= htmlspecialchars($orderData['details']['shippingAddress']) ?></td>
                                    <td>
                                        <?php
                                        $statusClass = ($orderData['details']['status'] == 'Paid') ? 'status-paid' : 'status-unpaid';
                                        ?>
                                        <span class="status-badge <?= $statusClass ?>"><?= htmlspecialchars($orderData['details']['status']) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($orderData['details']['orderDate']) ?></td> <!-- Display Order Date -->
                                    <td><?= htmlspecialchars($orderData['details']['completionDate']) ?></td> <!-- Display Completion Date -->
                                    <td>
                                        <?php
                                        // Calculate the total amount based on status
                                        $totalAmount = $orderData['details']['totalAmount'];

                                        if ($orderData['details']['status'] == 'UnPaid') {
                                            // Include SST and shipping fee if the status is 'Paid'
                                            $totalAmount += $sstAmount + $shippingFee;
                                        }

                                        // Display the total payment amount with currency format
                                        echo 'RM ' . number_format($totalAmount, 2);
                                        ?>
                                    </td>
                                    <td>
                                        <div class="button-container">
                                            <!-- Approve Request Button -->
                                            <a href="orderRefundApproval.php?orderId=<?= urlencode($orderId) ?>"
                                                class="button approve <?= ($orderData['details']['status'] == 'WAITFORAPPROVAL') ? '' : 'disabled' ?>"
                                                <?= ($orderData['details']['status'] == 'WAITFORAPPROVAL') ? '' : 'onclick="return false;"' ?>>Approve Request</a>

                                            <!-- Cancel Order Button -->
                                            <a href="orderCancelAdmin.php?orderId=<?= urlencode($orderId) ?>"
                                                class="button danger <?= ($orderData['details']['status'] != 'CANCELLED') ? '' : 'disabled' ?>"
                                                <?= ($orderData['details']['status'] != 'CANCELLED') ? '' : 'onclick="return false;"' ?>>Cancel Order</a>
                                        </div>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </table>

                    <!-- Pagination -->
                    <div class="pagination">
                        Page:
                        <?php
                        // Get total orders count
                        $totalOrder = $orderDA->getTotalOrder($searchBy);

                        $totalPages = ceil((int)$totalOrder / $itemsPerPage); // Calculate total pages

                        for ($i = 1; $i <= $totalPages; $i++) { ?>
                            <a href="?page=<?php echo $i; ?>" class="tableHref"><?= $i ?></a>
                        <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script src="../../assets/js/adminDarkMode.js"></script>
</body>
</html>
