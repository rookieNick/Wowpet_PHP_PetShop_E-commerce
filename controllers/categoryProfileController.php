<?php
require_once(__DIR__ . '/../includes/database/categoryDA.php');
require_once(__DIR__ . '/../includes/utilities/generateCategoryId.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Initialize variables
    $errors = [];
    $categoryDA = new CategoryDA();

    // Fetch form data
    $id = $_POST['categoryID'] ?? '';
    $petType = trim($_POST['pet_type'] ?? '');
    $suppliesType = trim($_POST['supplies_type'] ?? '');
    $updatedBy = $_SESSION['user']['id'] ?? '';
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $updatedDate = date("Y-m-d H:i:s");

    // Validate inputs
    if (empty($petType)) {
        $errors[] = "Pet type cannot be empty.";
    }
    if (empty($suppliesType)) {
        $errors[] = "Supplies type cannot be empty.";
    }

    // Check for duplicates
    if ($categoryDA->isDuplicateCategory($petType, $suppliesType)) {
        $errors[] = "Category already exists.";
    }

    // If validation passes, update the category
    if (empty($errors)) {
        $updatedCategory = [
            'id' => $id,
            'pet_type' => $petType,
            'supplies_type' => $suppliesType,
            'updated_by' => $updatedBy,
            'updated_date' => $updatedDate
        ];

        if ($categoryDA->updateRecord($updatedCategory)) {
            header("Location: /views/admin/categoryProfile.php?id=$id&success=1");
            exit;
        } else {
            $errors[] = "Failed to update category. Please try again.";
        }
    }

    // Redirect back with error messages
    $_SESSION['errors'] = $errors;
    header("Location: /views/admin/categoryProfile.php?id=$id&error=1");
    exit;
}
?>
