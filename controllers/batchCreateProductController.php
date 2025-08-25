<?php
require_once(__DIR__ . '/../includes/database/productDA.php');
require_once(__DIR__ . '/../includes/database/categoryDA.php');
require_once(__DIR__ . '/../includes/utilities/generateProductId.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];
    $productDA = new ProductDA();
    $categoryDA = new categoryDA();

    $user = $_SESSION['user']; // Current user session
    $createdBy = $user['id'] ?? '';
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $createdDate = date("Y-m-d H:i:s");

    $errors = [];

    if (is_uploaded_file($file)) {
        // Open the CSV file
        $handle = fopen($file, 'r');

        if ($handle !== false) {
            error_log("1");
            // // Read the first 3 bytes to check for BOM
            // $bom = fread($handle, 3);
            // if ($bom === "\xEF\xBB\xBF") {
            //     // BOM found, so we rewind the file to remove BOM
            //     fseek($handle, 0);
            // }

            // // Read the header row
            $header = fgetcsv($handle);
            // var_dump($header);  // Check what the header looks like

            // Expected columns
            $expectedColumns = ['Name', 'Description', 'Unit Price', 'Pet Type', 'Supplies Type', 'Stock', 'Isactive'];
            if ($header !== $expectedColumns) {
                error_log("2");
                header("Location: /views/admin/addProduct.php?errorImport=Invalid CSV format. Ensure the columns match the expected format: Name,Description,Unit Price, Pet Type, Supplies Type, Stock, Isactive");
            }
            error_log("3");

            // Get the base product ID
            $baseProductId = generateProductId();
            $idIndex = (int)substr($baseProductId, -4); // Extract numeric part of ID

            // Process each row
            $successCount = 0;
            while (($row = fgetcsv($handle)) !== false) {
                $name = trim($row[0]);
                $description = trim($row[1]);
                $price = trim($row[2]);
                $pet_type = trim($row[3]);
                $supplies_type = trim($row[4]);
                $stock = trim($row[5]);
                $isActive = trim($row[6]);

                $categoryID = null;

                // Validate data
                if (empty($name) || empty($description) || empty($price) || empty($pet_type) || empty($supplies_type) || empty($stock)) {
                    $errors[] = "Missing required fields in row: " . implode(', ', $row);
                    continue;
                }
                if (!is_numeric($price) || $price <= 0) {
                    $errors[] = "Invalid price in row: " . implode(', ', $row);
                    continue;
                }
                if (!ctype_digit($stock) || $stock < 0) {
                    $errors[] = "Invalid stock quantity in row: " . implode(', ', $row);
                    continue;
                }

                // Check if category exists
                $categories = $categoryDA->getAllCategoriesWithoutParameter();
                $categoryMatched = false;
                foreach ($categories as $category) {
                    if ($category['pet_type'] == $pet_type && $category['supplies_type'] == $supplies_type) {
                        $categoryID = $category['categoryID'];
                        $categoryMatched = true;
                        break;
                    }

                    if (!$categoryMatched) {
                        $errors[] = "Invalid category (Pet type or Supplies Type): " . implode(', ', $row);
                        header("Location: /views/admin/addProduct.php?error=1");
                    }
                }



                // Generate unique product ID
                $productId = substr($baseProductId, 0, -4) . str_pad($idIndex, 4, '0', STR_PAD_LEFT);

                // Prepare product data
                $newProduct = [
                    'productId' => $productId,
                    'productName' => $name,
                    'description' => $description,
                    'price' => $price,
                    'categoryID' => $categoryID,
                    'stock' => $stock,
                    'isActive' => $isActive,
                    'created_by' => $createdBy,
                    'created_date' => $createdDate,
                ];

                // Insert into database
                if ($productDA->addProduct($newProduct)) {
                    $successCount++;
                } else {
                    $errors[] = "Failed to insert row: " . implode(', ', $row);
                }

                $idIndex++; // Increment ID for the next product
            }

            fclose($handle);
        } else {
            $errors[] = "Failed to open the file.";
        }
    } else {
        $errors[] = "No file uploaded or invalid file.";
    }

    // If there were errors, set session and redirect
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: /views/admin/addProduct.php?error=1");
    }

    // Redirect for success or error
    header("Location: /views/admin/addProduct.php?success=1");
}
