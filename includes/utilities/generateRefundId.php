<?php

require_once(__DIR__.'/../database/refundDA.php'); // Include the Data Access class for refunds

// Function to generate refund ID
function generateRefundId() {
    $refundDA = new RefundDA();  // Create an instance of RefundDA to interact with the database

    // Get the latest refund ID from the database
    $latestRefundId = $refundDA->getLatestRefundId();

    // Get the current year and month
    $currentDate = new DateTime();
    $year = $currentDate->format('Y');
    $month = $currentDate->format('m');

    if ($latestRefundId) {
        // Extract the numeric part of the latest refund ID (last 4 digits)
        $index = (int)substr($latestRefundId, -4);
        $index++; // Increment the index
        $newId = "REF{$year}{$month}" . str_pad($index, 4, '0', STR_PAD_LEFT);  // Format the new refund ID
    } else {
        // If no refund ID found, start from REF20240001
        $newId = "REF{$year}{$month}0001";
    }

    return $newId; // Return the generated refund ID
}
?>
