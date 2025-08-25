<?php
session_start();

require_once(__DIR__ . '/../../includes/database/orderDA.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsManager($user);

$salesReport = new OrderDA();

// Get the current year in YYYY format
$currentYear = date('Y');

// Retrieve all orders for the current year (up to 1000 orders)
$orders = $salesReport->getAllOrder(null, 'ORDERID', 'ASC', 1, 1000);

// Initialize counters for paid, unpaid, and cancelled orders
$paidCount = 0;
$unpaidCount = 0;
$cancelledCount = 0;

// Loop through each order and check its payment status
foreach ($orders as $order) {
    $status = strtoupper($order['STATUS']); // Convert the order status to uppercase to avoid case-sensitivity issues
    if ($status === 'PAID') { // If the order is paid
        $paidCount++; // Increment the paid order count
    } elseif ($status === 'UNPAID') { // If the order is unpaid
        $unpaidCount++; // Increment the unpaid order count
    } elseif ($status === "CANCELLED") { // If the order is cancelled
        $cancelledCount++; // Increment the cancelled order count
    }
}

// Calculate the total number of orders to compute percentages
$totalOrders = $paidCount + $unpaidCount + $cancelledCount;
$paidPercentage = $totalOrders > 0 ? ($paidCount / $totalOrders) * 100 : 0;
$unpaidPercentage = $totalOrders > 0 ? ($unpaidCount / $totalOrders) * 100 : 0;
$cancelledPercentage = $totalOrders > 0 ? ($cancelledCount / $totalOrders) * 100 : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Status Report</title>
    <!-- Link to external CSS stylesheet for page styles -->
    <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
    <link rel="stylesheet" href="../../assets/css/adminTable.css" />
    <!-- Link to Chart.js library for creating the chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
    <style>
        /* Basic styling for the page */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        /* Container for centering content on the page */
        .container {
            width: 100%;
            height: 650px;
            background-color: inherit;
            /*rgb(227, 242, 253) */
            text-align: center;

            position: absolute;
            left: 0px;
        }

        /* Styling for the page heading */
        .reportTitle {
            color: #333;

            width: 100%;
            text-align: center;

            margin: 0 auto;
        }

        /* Ensures the canvas (for the chart) is centered and displayed nicely */
        canvas {
            display: block;
            margin: 20px auto;

            width: 300px !important;
            height: 300px !important;
        }

        /* Styling for the percentage display above the pie chart */
        .percentage-display {
            /* display: flex;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 16px;
            font-weight: bold; */

            z-index: 99;

            width: 100%;

            position: absolute;
            top: 100px;
            text-align: center;
        }

        .percentage-display span {
            /* margin: 0 15px; */

            z-index: 99;
        }
    </style>
</head>

<body>
    <?php include(__DIR__ . '/../../templates/manageNavBar.php'); ?>


    <div class="body-content">
        <section class="content">
            <div class="table-container">
                <!-- Display the report title, showing the current year dynamically -->
                <h1 class="reportTitle">Order Status Report for Year <?php echo $currentYear; ?></h1>

                <!-- Display the Paid, Unpaid, and Cancelled percentages above the pie chart -->
                <div class="percentage-display">
                    <span style="color: rgba(75, 192, 192, 1);">Paid: <?php echo round($paidPercentage, 2); ?>%</span>
                    <span style="color: rgba(255, 99, 132, 1);">Unpaid: <?php echo round($unpaidPercentage, 2); ?>%</span>
                    <span style="color: rgba(201, 203, 207, 1);">Cancelled: <?php echo round($cancelledPercentage, 2); ?>%</span>
                </div>
                <div class="container">


                    <!-- Placeholder for the order status pie chart -->
                    <canvas id="orderStatusChart"></canvas>
                </div>
            </div>



        </section>
    </div>




    <script>
        // Prepare the data for the pie chart, based on the paid, unpaid, and cancelled order counts
        const statusData = [<?php echo $paidCount; ?>, <?php echo $unpaidCount; ?>, <?php echo $cancelledCount; ?>];

        // Get the canvas element to render the chart
        const ctx = document.getElementById('orderStatusChart').getContext('2d');

        // Create a new Pie chart using Chart.js
        new Chart(ctx, {
            type: 'pie', // Set chart type to 'pie'
            data: {
                labels: ['Paid', 'Unpaid', 'Cancelled'], // Labels for the chart
                datasets: [{
                    data: statusData, // Data values for the statuses
                    backgroundColor: ['rgba(75, 192, 192, 0.7)', 'rgba(255, 99, 132, 0.7)', 'rgba(201, 203, 207, 0.7)'], // Colors for the pie slices
                    borderColor: ['rgba(75, 192, 192, 1)', 'rgba(255, 99, 132, 1)', 'rgba(201, 203, 207, 1)'], // Border colors for the slices
                    borderWidth: 1 // Set border width for the slices
                }]
            },
            options: {
                responsive: true, // Ensure the chart resizes automatically based on screen size
                plugins: {
                    tooltip: {
                        callbacks: {
                            // Customize the tooltip to show the number of orders and percentage for each status
                            label: function(tooltipItem) {
                                const index = tooltipItem.dataIndex; // Get index of the hovered slice
                                const percentages = [
                                    '<?php echo round($paidPercentage, 2); ?>',
                                    '<?php echo round($unpaidPercentage, 2); ?>',
                                    '<?php echo round($cancelledPercentage, 2); ?>'
                                ];
                                return tooltipItem.label + ': ' + tooltipItem.raw + ' orders (' + percentages[index] + '%)';
                            }
                        }
                    },
                    legend: {
                        position: 'top', // Position the legend at the top of the chart
                    }
                }
            }
        });
    </script>
</body>

</html>