<?php
require_once(__DIR__.'/../database/orderLineDA.php'); // Include the Data Access class for order lines

// Function to generate order line ID
function generateOrderLineId() {
    $orderLineDA = new OrderLineDA();  // Create an instance of OrderLineDA to interact with the database

    // Get the latest order line ID in the table
    $latestOrderLineId = $orderLineDA->getLatestOrderLineId();

    // Get the current year and month
    $currentDate = new DateTime();
    $year = $currentDate->format('Y');
    $month = $currentDate->format('m');

    if ($latestOrderLineId) {
        // Extract the numeric part of the latest order line ID (last 5 digits)
        $index = (int)substr($latestOrderLineId, -4);
        $index++; // Increment the index
        $newId = "ORL{$year}" . str_pad($index, 4, '0', STR_PAD_LEFT);  // Format the new order line ID
    } else {
        // If no order line ID is found, start from ORL202400001 for the first order line
        $newId = "ORL{$year}0001";
    }

    return $newId; // Return the generated order line ID
}
?>