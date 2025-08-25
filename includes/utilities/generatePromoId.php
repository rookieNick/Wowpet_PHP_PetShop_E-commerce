<?php

require_once(__DIR__.'/../database/promotionDA.php');

// Function to generate Promotion ID
function generatePromotionId() {
    $promotionDA = new PromotionDA(); // Create an instance of PromotionDA to interact with the database

    // Get the latest promotion ID from the database
    $latestId = $promotionDA->getLatestPromotionId();

    if ($latestId) {
        // Increment the latest ID by 1
        $newId = (int)$latestId + 1;
    } else {
        // Start with 101 if no promotion ID is found
        $newId = 101;
    }

    return $newId; // Return the generated Promotion ID
}
