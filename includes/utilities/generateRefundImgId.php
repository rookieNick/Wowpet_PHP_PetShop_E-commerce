<?php

require_once(__DIR__.'/../database/refundImgDA.php'); // Include the Data Access class for refunds

// Function to generate refund image ID
function generateRefundImageId() {
    $refundImgDA = new RefundImgDA();  // Create an instance of RefundImgDA to interact with the database

    // Get the latest refund image ID from the database
    $latestRefundImageId = $refundImgDA->getLatestRefundImageId();
    echo "Latest Refund Image ID: $latestRefundImageId\n"; // Debugging output

    // Get the current year and month
    $currentDate = new DateTime();
    $year = $currentDate->format('Y');
    $month = $currentDate->format('m');

    if ($latestRefundImageId) {
        // Extract the numeric part (last 4 digits) from the latest refund image ID
        if (preg_match('/^REFIMG(\d{4})(\d{2})(\d{4})$/', $latestRefundImageId, $matches)) {
            $index = (int)$matches[3]; // The last 4 digits
            $index++; // Increment the index for the new image ID
            $newId = "REFIMG{$year}{$month}" . str_pad($index, 4, '0', STR_PAD_LEFT);  // Format the new refund image ID
        } else {
            // If the latest ID is not in the expected format, start from REFIMGYYYYMM0001
            $newId = "REFIMG{$year}{$month}0001";
        }
    } else {
        // If no refund image ID found, start from REFIMGYYYYMM0001
        $newId = "REFIMG{$year}{$month}0001";
    }

    echo "Generated Refund Image ID: $newId\n"; // Debugging output

    return $newId; // Return the generated refund image ID
}

?>
