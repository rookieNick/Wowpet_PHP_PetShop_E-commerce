<?php
require_once(__DIR__ . '/../includes/database/categoryDA.php');
require_once(__DIR__ . '/../includes/utilities/generateCategoryId.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Initialize variables
    $errors = [];
    $categoryDA = new CategoryDA();

    // Fetch form data
    $id = generateCategoryId();
    $petType = trim($_POST['pet_type'] ?? '');
    $suppliesType = trim($_POST['supplies_type'] ?? '');
    $createdBy = $_SESSION['user']['id'] ?? '';
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $createdDate = date("Y-m-d H:i:s");
    $status = "Active";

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

    // If validation passes, create the new category
    if (empty($errors)) {
        $newCategory = [
            'id' => $id,
            'pet_type' => $petType,
            'supplies_type' => $suppliesType,
            'created_by' => $createdBy,
            'created_date' => $createdDate,
            'status' => $status
        ];

        if ($categoryDA->addRecord($newCategory)) {
            unset($_SESSION['newCategory']);

            header("Location: /views/admin/addCategory.php?success=1");
            exit;
        } else {
            $errors[] = "Failed to add category. Please try again.";
        }
    } else {
        // If there are errors, redirect back with error messages and form data
        $newCategory = [
            'id' => $id,
            'pet_type' => $petType,
            'supplies_type' => $suppliesType
        ];

        $_SESSION['newCategory'] = $newCategory;
        $_SESSION['errors'] = $errors;

        header("Location: /views/admin/addCategory.php?error=1");
        exit;
    }
}
?>
