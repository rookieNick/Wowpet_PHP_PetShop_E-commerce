<?php
session_start();
require_once(__DIR__ . '/../../includes/database/userDA.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsManager($user);

$userDA = new userDA();

// Get search, sort, and page parameters from the form submission or set defaults
$searchBy = $_GET['searchBy'] ?? '';
$sortBy = $_GET['sortBy'] ?? 'id';
$sortOrder = $_GET['sortOrder'] ?? 'DESC';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 10; // Change as needed
$searchPosition = "Staff";

// Call the function to get all records for the "Customer" position
$staffRecords = $userDA->getAllUsers($searchBy, $sortBy, $sortOrder, $page, $itemsPerPage, $searchPosition);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Staff</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />
    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
    <link rel="stylesheet" href="../../assets/css/adminTable.css" />
    <!-- Logo CSS -->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
</head>

<body id="manageStaffPage">
    <?php include(__DIR__ . '/../../templates/manageNavBar.php'); ?>

    <div class="body-content">
        <section class="content">

            <div class="table-container">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <td>Staff ID</td>
                                <td>Name</td>
                                <td>Email</td>
                                <td>Phone Number</td>
                                <td>Gender</td>
                                <td>IC</td>
                                <td>Username</td>
                                <td>Status</td>
                            </tr>
                        </thead>
                        <?php if (!empty($staffRecords)): ?>
                            <?php foreach ($staffRecords as $staff): ?>
                                <tr>
                                    <td>
                                        <a href="/views/admin/staffProfile.php?id=<?=$staff['id']?>" class="tableHref">
                                            <?= htmlspecialchars($staff['id']); ?>
                                        </a>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars(($staff['firstName'] ?? 'unset') . " " . ($staff['lastName'] ?? 'unset')); ?>
                                    </td>
                                    <td><?= htmlspecialchars($staff['gmail'] ?? 'unset'); ?></td>
                                    <td><?= htmlspecialchars($staff['phoneNumber'] ?? 'unset'); ?></td>
                                    <td><?= htmlspecialchars($staff['gender'] ?? 'unset'); ?></td>
                                    <td><?= htmlspecialchars($staff['ic'] ?? 'unset'); ?></td>
                                    <td><?= htmlspecialchars($staff['username'] ?? 'unset'); ?></td>
                                    <td><?= htmlspecialchars($staff['status'] ?? 'unset'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8">No staff records found.</td>
                            </tr>
                        <?php endif; ?>
                    </table>

                    <!-- Pagination -->
                    <div class="pagination">
                        Page:
                        <?php
                        $totalUsers = $userDA->getTotalUsers($searchBy, $searchPosition); // Implement this method to get the total count of products
                        $totalPages = ceil($totalUsers / $itemsPerPage);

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
