<?php
session_start();

require_once(__DIR__ . '/../../includes/utilities/generateUserId.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');
require_once(__DIR__ . '/../../includes/helper/buttonHelper.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsManager($user);

// Retrieve session data
$returnedNewStaff = $_SESSION['returnedNewStaff'] ?? [];
$errorMessages = $_SESSION['errorMsg'] ?? '';
unset($_SESSION['errorMsg']);
unset($_SESSION['returnedNewStaff']);

// Assign user data to variables with fallback defaults
$id = generateUserId();
$gmail = $returnedNewStaff['gmail'] ?? '';
$password = $returnedNewStaff['password'] ?? '';
$confirmPassword = $returnedNewStaff['confirmPassword'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Add Staff</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />
    <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
    <link rel="stylesheet" href="../../assets/css/adminAddAccBackground.css" />
    <!-- Boxicons CSS -->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
</head>

<body id="addStaffPage">
    
    <?php include(__DIR__ . '/../../templates/manageNavBar.php'); ?>
    
    <div class="body-content">
    
        <!-- Add Staff -->
        <section class="content" id="createStaff">

            <!-- Display error messages -->
            <?php if ($errorMessages !== '') { ?>
                <div class="side-content">
                    <h4 style="color:red">Error! Please follow the format below:</h4>
                    <?php $errorMessage = explode("\n", $errorMessages);
                        for ($index = 0; $index < count($errorMessage); $index++) {
                            if (trim($errorMessage[$index]) !== '') { //skip empty messages
                    ?>
                        <h5 style="color:red"><?= ($index + 1) . ". " . htmlspecialchars($errorMessage[$index]) ?></h5>
                    <?php }} ?>
                </div>
            <?php } ?>
            
            <div class="form signup" id="addStaffForm">
                <div class="form-content">
                    <header>Create Staff Account</header>
                    <form action="/controllers/addStaffController.php" method="post">

                        <div class="form-section">
                            <div class="center-form-section">
                                Email
                                <div class="field">
                                    <?php html_email('gmail', "placeholder='Email' class='input inputHighlight' required"); ?>
                                </div>
                                Password
                                <div class="field">
                                    <?php html_password('password', "placeholder='Password' class='password inputHighlight' required"); ?>
                                    <i class='bx bx-refresh refresh-icon' onclick="generateRandomPassword('password')"></i>
                                </div>
                                Confirm Password
                                <div class="field">
                                    <?php html_password('confirmPassword', "placeholder='Confirm Password' class='password inputHighlight' required"); ?>
                                </div>
                                <div>
                                    <input type="checkbox" id="showPassword" onchange="togglePasswordVisibility(this)">
                                    <label for="showPassword">Show Password</label>
                                </div>
                                <div style="padding-top:15px">
                                    <label>
                                        <input type="radio" name="correctRadioButton" value="true" required>
                                        Yes, the entered information is correct
                                    </label>
                                </div>
                            </div>
                        </div>

                        <small style="color: red">Password length must be more than 6 and include at least 1 lowercase, uppercase, special, and number character</small>

                        <div class="field button-field">
                            <?php html_submit('createBtn', 'CREATE', "class='btn blueBtn'"); ?>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <!-- Back to manage staff -->
    <section class="content" id="manageStaff">
        <div class="manageHead">
            <a href="manageStaff.php" class="nav-link">
                <span class="link">Back</span>
            </a>
        </div>
    </section>

    <script src="../../assets/js/adminDarkMode.js"></script>
    <script src="../../assets/js/addStaff.js"></script>
</body>

</html>
