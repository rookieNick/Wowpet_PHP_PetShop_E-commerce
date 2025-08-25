<?php
session_start();
require_once(__DIR__ . '/../includes/database/userDA.php');
require_once(__DIR__ . '/../includes/database/productDA.php');

$userDA = new UserDA();
$productDA = new productDA();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_SESSION['user'] ?? [];

    // Get the JSON data from the request
    $data = json_decode(file_get_contents('php://input'), true);

    // Extract action and product IDs
    $action = $data['action'];
    $productIds = explode(',', $data['productIds']); // Convert the comma-separated string into an array
    $updatedBy = $user['id'];
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $updatedDate = date("Y-m-d H:i:s");

    // Process the activation or deactivation of products
    if ($action === 'activate') {
        // Activate products logic

        foreach ($productIds as $productId) {
            $productDA->activateProduct($productId, $updatedBy, $updatedDate);
        }
    } elseif ($action === 'deactivate') {
        // Deactivate products logic
        foreach ($productIds as $productId) {
            $productDA->deactivateProduct($productId, $updatedBy, $updatedDate);
        }
    }

    // Return a response
    echo json_encode(['success' => true]); // Assuming success, change as needed
}
