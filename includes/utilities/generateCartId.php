<?php

require_once(__DIR__.'/../database/cartDA.php'); // Include the Data Access class for orders

// Function to generate order ID
function generateCartId() {
    $cartDA = new cartDA();  // Create an instance of OrderDA to interact with the database

    // Get the latest order ID from the database
    $latestCartId = $cartDA->getLatestCartId();

    // Get the current year and month
    $currentDate = new DateTime();
    $year = $currentDate->format('Y');
    $month = $currentDate->format('m');

    if ($latestCartId) {
        // Extract the numeric part of the latest order ID (last 4 digits)
        $index = (int)substr($latestCartId, -4);
        $index++; // Increment the index
        $newId = "CR{$year}{$month}" . str_pad($index, 4, '0', STR_PAD_LEFT);  // Format the new order ID
    } else {
        // If no order ID found, start from CR20240001
        $newId = "CR{$year}{$month}0001";
    }

    return $newId; // Return the generated order ID
}
?>