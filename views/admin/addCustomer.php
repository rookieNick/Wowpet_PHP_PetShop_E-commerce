<?php
session_start();

require_once(__DIR__ . '/../../includes/utilities/generateUserId.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');
require_once(__DIR__ . '/../../includes/helper/buttonHelper.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsAdmin($user);
$newCustomer = $_SESSION['newCustomer'] ?? [];

// Extract POST data
$id = generateUserId();
// Assign user data to variables with fallback defaults
$firstName = $newCustomer['firstName'] ?? '';
$lastName = $newCustomer['lastName'] ?? '';
$username = $newCustomer['username'] ?? '';
$password = $newCustomer['password'] ?? '';
$gmail = $newCustomer['gmail'] ?? '';
$phoneNumber = $newCustomer['phoneNumber'] ?? '';
$gender = $newCustomer['gender'] ?? '';
$address = $newCustomer['address'] ?? '';
$ic = $newCustomer['ic'] ?? '';
$birthday = $newCustomer['birthday'] ?? '';
$profile_file_path = $newCustomer['profile_file_path'] ?? '';

$errorMessages = $_SESSION['errors'] ?? '';
// Clear errors after displaying
unset($_SESSION['errors']);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Add Customer</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
    <link rel="stylesheet" href="../../assets/css/adminTable.css" />
    <link rel="stylesheet" href="../../assets/css/addCustomer.css" />
    <!-- Logo CSS -->
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
    <script src="/assets/js/blockInspect.js"></script>
    </head>

<body>


    <?php include(__DIR__ . '/../../templates/manageNavBar.php'); ?>
    <div class="body-content">

        <!-- Add Customer -->
        <section class="content" id="addCustomer">
            <div class="form signup" id="addCustomerForm">
                <div class="form-content">
                    <header>Add Customer</header>

                    <form action="/controllers/addCustomerController.php" method="post">

                        <!-- Display error messages -->
                        <?php if (!empty($errorMessages)) : ?>
                            <div class>
                                <h6 style="color:red">Error! Please follow the format below:</h6>
                                <?php foreach ($errorMessages as $index => $message) : ?>
                                    <div style="color:red"><?php echo ($index + 1) . ". " . htmlspecialchars($message); ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>


                        <!-- Display success message -->
                        <?php if (isset($_GET['success']) && $_GET['success'] == 1) : ?>
                            <div>
                                <h6 style="color:green">Success! Customer has been added successfully.</h6>
                            </div>
                        <?php endif; ?>

                        <div class="form-section">
                            <div class="center-form-section">
                                ID
                                <div class="field input-field">
                                    <?php html_text('id', "class='input' value='" . htmlspecialchars($id) . "' disabled"); ?>
                                </div>
                                First Name
                                <div class="field input-field">
                                    <?php html_text('firstName', "placeholder='First Name' class='input' required value='" . htmlspecialchars($firstName) . "'"); ?>
                                </div>
                                Last Name
                                <div class="field input-field">
                                    <?php html_text('lastName', "placeholder='Last Name' class='input' required value='" . htmlspecialchars($lastName) . "'"); ?>
                                </div>
                                Username
                                <div class="field input-field">
                                    <?php html_text('username', "placeholder='Username' class='input' required value='" . htmlspecialchars($username) . "'"); ?>
                                </div>
                                Email
                                <div class="field input-field">
                                    <?php html_email('gmail', "placeholder='Email' class='input' required value='" . htmlspecialchars($gmail) . "'"); ?>
                                </div>
                                Phone Number
                                <div class="field input-field">
                                    <?php html_text('phoneNumber', "placeholder='Phone Number' class='input' required value='" . htmlspecialchars($phoneNumber) . "'"); ?>
                                </div>
                                Gender
                                <div class="field input-field">
                                    <select name="gender" id="gender" required>
                                        <option value="" disabled selected>Select Gender</option>
                                        <option value="Male" <?php echo $gender === 'Male' ? 'selected' : ''; ?>>Male</option>
                                        <option value="Female" <?php echo $gender === 'Female' ? 'selected' : ''; ?>>Female</option>
                                    </select>
                                </div>
                                Address
                                <div class="field input-field">
                                    <?php html_text('address', "placeholder='Address' class='input' required value='" . htmlspecialchars($address) . "'"); ?>
                                </div>
                                IC
                                <div class="field input-field">
                                    <?php html_text('ic', "placeholder='IC' class='input' required value='" . htmlspecialchars($ic) . "'"); ?>
                                </div>
                                Birthday
                                <div class="field input-field">
                                    <?php html_date('birthday', "placeholder='Birthday' class='input' required value='" . htmlspecialchars($birthday) . "'"); ?>
                                </div>
                                Password
                                <div class="field input-field">
                                    <?php html_password('password', "placeholder='Password' class='password' required value='" . htmlspecialchars($password) . "'"); ?>
                                </div>
                                <div>
                                    <input type="checkbox" id="showPassword" onchange="togglePasswordVisibility(this)">
                                    <label for="showPassword">Show Password</label>
                                </div>
                            </div>
                        </div>
                        <small style="color: red">Password length must be more than 6 and include at least 1 lower, upper, special, number character</small>
                        <div class="field button-field">
                            <?php html_submit('createBtn', 'CREATE', "class='btn btn-primary'"); ?>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <!-- Back to manage customer -->
    <section class="content" id="manageCustomer">
        <div class="manageHead">
            <a href="manageCustomer.php" class="nav-link">
                <span class="link">Back</span>
            </a>
        </div>
    </section>
    <script src="../../assets/js/adminDarkMode.js"></script>
    <script src="../../assets/js/addStaff.js"></script>
</body>

</html>