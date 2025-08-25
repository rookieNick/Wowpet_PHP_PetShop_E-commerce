<?php
session_start();
require_once(__DIR__ . '/../../includes/database/userDA.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsManager($user);

// Retrieve the registered staff account from the session
$registeredStaffAccount = $_SESSION['registerStaffAccount'] ?? null;

if ($registeredStaffAccount) {
    $accountID = $registeredStaffAccount['id'] ?? 0;
    $gmail = $registeredStaffAccount['gmail'] ?? '';
    $password = $registeredStaffAccount['password'] ?? '';
    $createdBy = $registeredStaffAccount['created_by'] ?? '';
    $updatedBy = $registeredStaffAccount['updated_by'] ?? '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WOWPET | Add Staff</title>
    <link rel="icon" type="image/png" href="../../assets/pic/logo3.png" />
    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
    <link rel="stylesheet" href="../../assets/css/adminAddAccBackground.css" />
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <!-- Boxicons CSS -->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
</head>
<body>
    <?php include (__DIR__ . '/../../templates/manageNavBar.php');?>

    <div class="body-content">
        <!-- Create Staff -->
        <section class="content" id="createStaff">
            <div class="form signup" id="regStaffSuccessBox">
                <div class="form-content">
                    <header style="color:greenyellow">Create Staff Successful</header>
                    <form>
                        <div class="form-section">
                            <div class="center-form-section">
                                <label for="accountID">Staff ID</label>
                                <div class="field input-field">
                                    <input type="text" placeholder="Staff ID" class="inputForm" id="accountID" name="accountID" readonly value="<?= htmlspecialchars($accountID) ?>">
                                </div>
                                <label for="gmail">Email</label>
                                <div class="field input-field">
                                    <input type="email" placeholder="Email" class="input inputForm" name="gmail" id="gmail" required readonly value="<?= htmlspecialchars($gmail) ?>">
                                </div>
                                <label for="password">Password</label>
                                <div class="field input-field">
                                    <input type="text" placeholder="Password" class="password inputForm" name="password" id="password" required readonly value="<?= htmlspecialchars($password) ?>">
                                </div>
                            </div>
                        </div>
                        <small style="color: red">Please remember to share these account details with the new staff member so they can login using STAFF ID and PASSWORD and update their information.</small>
                        <div class="field button-field">
                            <a href="addStaff.php"><input type="button" id="completeBtn" name="completeBtn" class="btn blueBtn" value="COMPLETE" /></a>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <script src="../../assets/js/adminDarkMode.js"></script>
</body>
</html>
