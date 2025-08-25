<?php
require_once(__DIR__.'/../database/vouchersDA.php');

// Function to generate Voucher ID
function generateVoucherId() {
    $voucherDA = new voucherDA();  // Create an instance of voucherDA to interact with the database

    // Get the latest voucher ID from the database
    $latestVoucherId = $voucherDA->getLatestVoucherId();

    if ($latestVoucherId) {
        // Extract the numeric part of the latest voucher ID (last 3 digits)
        $index = (int)substr($latestVoucherId, -3);
        $index++; // Increment the index
        $newId = "VCH" . str_pad($index, 3, '0', STR_PAD_LEFT);  // Format the new voucher ID
    } else {
        // If no voucher ID found, start from 001
        $newId = "VCH001";
    }

    return $newId; // Return the generated voucher ID
}
?>