<?php
session_start();
require_once(__DIR__ . '/../../includes/database/categoryDA.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsAdmin($user);

$categoryDA = new categoryDA();

// Get search, sort, and page parameters from the form submission or set defaults
$searchBy = $_GET['searchBy'] ?? '';
$sortBy = $_GET['sortBy'] ?? 'categoryID';
$sortOrder = $_GET['sortOrder'] ?? 'ASC';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 10; // Change as needed

// Call the function to get all products based on parameters
$categories = $categoryDA->getAllCategories($searchBy, $sortBy, $sortOrder, $page, $itemsPerPage);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Categories</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />
    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
    <link rel="stylesheet" href="../../assets/css/adminTable.css" />
    <!-- Boxicons CSS -->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
    <script src="/assets/js/blockInspect.js"></script>
    </head>

<body id="manageProductPage">
    <?php include(__DIR__ . '/../../templates/manageNavBar.php'); ?>

    <div class="body-content">
        <section class="content">
            <div class="table-container">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <td>Category ID</td>
                                <td>Supplies Type</td>
                                <td>Pet Type</td>
                            </tr>
                        </thead>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td><a href="/views/admin/categoryProfile.php?id=<?= $category['categoryID'] ?>" class="tableHref"><?php echo htmlspecialchars($category['categoryID']); ?></a></td>
                                    <td><?php echo htmlspecialchars($category['supplies_type']); ?></td>
                                    <td><?php echo htmlspecialchars($category['pet_type']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8">No category found.</td>
                            </tr>
                        <?php endif; ?>
                    </table>

                    <!-- Pagination -->
                    <div class="pagination">
                        Page:
                        <?php
                        $totalCategories = $categoryDA->getTotalCategories($searchBy); // Implement this method to get the total count of products
                        $totalPages = ceil($totalCategories / $itemsPerPage);

                        for ($i = 1; $i <= $totalPages; $i++) { ?>
                            <a> | </a>
                            <a href="?searchBy=<?php echo htmlspecialchars($searchBy) ?>&sortBy=<?php echo htmlspecialchars($sortBy) ?>&sortOrder=<?php echo htmlspecialchars($sortOrder) ?>&page=<?php echo $i; ?>" class="tableHref"><?php echo $i; ?></a>
                        <?php
                        }
                        ?>
                        <a> | </a>
                    </div>
                </div>
            </div>



        </section>
    </div>

    <script src="../../assets/js/adminDarkMode.js"></script>
</body>

</html>