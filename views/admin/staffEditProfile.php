<!DOCTYPE html>
<html lang="en">

<?php
    session_start();
    require_once(__DIR__ . '/../../includes/database/userDA.php');
    require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');
    require_once(__DIR__ . '/../../includes/helper/buttonHelper.php');
    $userDA = new UserDA();
    $user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
    checkIsAdmin($user);

    // Initialize variables
    $accountID = 0;
    $firstName = "";
    $lastName = "";
    $gmail = "";
    $phoneNumber = "";
    $gender = "";
    $ic = "";
    $birthday = "";
    $username = "";
    $password = "";
    $created_date = "";
    $updated_date = "";
    $position = "";
    $status = "";
    $wallet = 0.0;
    $created_by = "";
    $updated_by = "";

    // // Get current login account info from session
    // $account = isset($_SESSION['account']) ? $_SESSION['account'] : null;
    //$user     //staffAcc

    $returnedAcc = isset($_SESSION['accountReturn']) ? $_SESSION['accountReturn'] : null;
    if ($returnedAcc) {
        unset($_SESSION['accountReturn']);
    }
    if ($returnedAcc !== null) {
        // For edit error then edit again
        $accountID = $returnedAcc['id'];
        $firstName = $returnedAcc['firstName'];
        $lastName = $returnedAcc['lastName'];
        $gmail = $returnedAcc['gmail'];
        $phoneNumber = $returnedAcc['phoneNumber'];
        $gender = $returnedAcc['gender'];
        $ic = $returnedAcc['ic'];
        $birthday = $returnedAcc['birthday'];
        $username = $returnedAcc['username'];
        $password = $returnedAcc['password'];

    } elseif (isset($user['status']) && $user['status'] === 'Unset') {
        // For new staff first login
        $accountID = $user['id'];
        $gmail = $user['gmail'];
        $password = $user['password'];
        $created_date = $user['created_date'];
        $updated_date = $user['updated_date'];
        $status = $user['status'];
        $position = $user['position'];
        $created_by = $user['created_by'];
        $updated_by = $user['updated_by'];

    } elseif (isset($user['position']) && ($user['position'] === 'Manager' || $user['position'] === 'Staff')) {
        // For staff/manager editing their profile themselves
        $accountID = $user['id'];
        $firstName = $user['firstName'];
        $lastName = $user['lastName'];
        $gmail = $user['gmail'];
        $phoneNumber = $user['phoneNumber'];
        $gender = $user['gender'];
        $ic = $user['ic'];
        $birthday = $user['birthday'];
        $username = $user['username'];
        
        // Retrieve temp account for encrypted password
        $tempAccount = $userDA->getRecord($accountID);
        $password = $tempAccount['password'];

        $created_date = $user['created_date'];
        $updated_date = $user['updated_date'];
        $status = $user['status'];
        $wallet = $user['wallet'];
        $position = $user['position'];
        $created_by = $user['created_by'];
        $updated_by = $user['updated_by'];
    }

    $success = $_GET['success'] ?? '';
    $errorMsgProfile = $_SESSION['errorMsgProfile'] ?? '';
    if ($errorMsgProfile) {
        unset($_SESSION['errorMsgProfile']);
    }
?>

    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>WOWPET | Edit Profile</title>
        <link rel="icon" type="image/png" href="../../assets/images/logo3.png"/>
        <!-- CSS -->
        <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
        <link rel="stylesheet" href="../../assets/css/adminAddAccBackground.css" />
        <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->
        <!-- Boxicons CSS -->
        <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
    </head>
    <body id="staffEditProfilePage">
        <?php include (__DIR__ . '/../../templates/manageNavBar.php');?>
        
        <div class="body-content">
            <!-- create staff -->
            <section class="content" id="createStaff">

                <?php if (!empty($errorMsgProfile)) { ?>
                <div class="side-content">
                    <div class="error-messages">
                        <h4 class="error-heading">Error! Please follow the format below before proceeding to any of the functions</h4>
                        <?php
                            $errorMessages = explode("\n", $errorMsgProfile);
                            for ($index = 0; $index < count($errorMessages); $index++) {
                                if (trim($errorMessages[$index]) !== '') { //skip empty messages
                        ?>
                                <h5 class="error-message"><?= ($index + 1) . ". " . htmlspecialchars($errorMessages[$index]) ?></h5>
                            <?php }
                            } ?>
                    </div>
                </div>
                <?php } ?>
                <?php if ($success == '1') { ?>
                <div class="side-content">
                    <div class="success-message">
                        <h5>Edited successfully!</h5>
                    </div>
                </div>
                <?php }?>

                <div class="form signup editStaff" id="editStaffForm">
                    <div class="form-content">
                        <header>Edit Profile</header>

                        <form action="../../controllers/staffEditProfileController.php" method="post">
                            <div class="form-section">
                            <?php html_hidden('created_by');
                                  html_hidden('created_date'); ?>
                                <div class="left-form-section">
                                    Staff ID
                                    <div class="field">
                                        <?php html_text('accountID', "placeholder='Staff Id' class='input readOnly' readonly required"); ?>
                                    </div>
                                    First Name
                                    <div class="field">
                                        <?php html_text('firstName', "placeholder='First Name' class='input inputHighlight' required"); ?>
                                    </div>
                                    Last Name
                                    <div class="field">
                                        <?php html_text('lastName', "placeholder='Last Name' class='input inputHighlight' required"); ?>
                                    </div>
                                    Username
                                    <div class="field">
                                        <?php html_text('username', "placeholder='Username' class='input inputHighlight' required"); ?>
                                    </div>
                                    Email
                                    <div class="field">
                                        <?php html_email('gmail', "placeholder='Email' class='input inputHighlight' required"); ?>
                                    </div>
                                    Phone Number
                                    <div class="field">
                                        <?php html_tel('phoneNumber', "placeholder='Phone Number' class='input inputHighlight' required"); ?>
                                    </div>
                                </div>

                                <div class="right-form-section">
                                    Gender
                                    <select name="gender" id="gender" class="field" required>
                                        <option value="Male" <?= $gender === "Male" ? "selected" : "" ?>>Male</option>
                                        <option value="Female" <?= $gender === "Female" ? "selected" : "" ?>>Female</option>
                                        <option value="Other" <?= $gender === "Other" ? "selected" : "" ?>>Other</option>
                                    </select>
                                    IC
                                    <div class="field">
                                        <?php html_text('ic', "placeholder='IC Number' class='input inputHighlight' required"); ?>
                                    </div>
                                    Birthday
                                    <div class="field">
                                        <?php html_date('birthday', "placeholder='Birthday' class='input inputHighlight'"); ?>
                                    </div>
                                    Password 
                                    <div class="field">
                                        <?php html_password('password', "placeholder='Password' class='password inputHighlight' required"); ?>
                                    </div>
                                    Confirm password
                                    <div class="field">
                                        <input type="password" placeholder="Confirm password" class="password inputHighlight" name="confirmPassword" id="confirmPassword" required value="<?= htmlspecialchars($password) ?>">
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
                            <small style="color: red">Password length must be more than 6 and include at least 1 lower, upper, special, number character</small>

                            <div class="field button-field">
                                <?php html_submit('updateBtn', 'UPDATE', "class='blueBtn'"); ?>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

        </div>


        <script src="../../assets/js/adminDarkMode.js"></script>
        <script src="../../assets/js/addStaff.js"></script>
    </body>
</html>

