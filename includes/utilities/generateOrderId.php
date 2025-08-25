<?php

require_once(__DIR__.'/../database/orderDA.php'); // Include the Data Access class for orders

// Function to generate order ID
function generateOrderId() {
    $orderDA = new OrderDA();  // Create an instance of OrderDA to interact with the database

    // Get the latest order ID from the database
    $latestOrderId = $orderDA->getLatestOrderId();

    // Get the current year and month
    $currentDate = new DateTime();
    $year = $currentDate->format('Y');
    $month = $currentDate->format('m');

    if ($latestOrderId) {
        // Extract the numeric part of the latest order ID (last 4 digits)
        $index = (int)substr($latestOrderId, -4);
        $index++; // Increment the index
        $newId = "OR{$year}{$month}" . str_pad($index, 4, '0', STR_PAD_LEFT);  // Format the new order ID
    } else {
        // If no order ID found, start from OR20240001
        $newId = "OR{$year}{$month}0001";
    }

    return $newId; // Return the generated order ID
}
?> 