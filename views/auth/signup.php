<?php
// Start the session
session_start();

// Fetch the 'account' object from session
$account = isset($_SESSION['account']) ? $_SESSION['account'] : null;

// Initialize variables
$firstName = "";
$lastName = "";
$gmail = isset($_SESSION['email']) ? $_SESSION['email'] : "";
$phoneNumber = "";
$gender = "";
$address = "";
$ic = "";
$birthday = "";
$username = "";
$password = "";
$confirmPassword = "";

// Check if the account exists and retrieve values
if ($account !== null) {
    // Initialize variables
    $firstName = isset($account['firstName']) ? $account['firstName'] : "";
    $lastName = isset($account['lastName']) ? $account['lastName'] : "";
    // $gmail = isset($account['gmail']) ? $account['gmail'] : "";
    $phoneNumber = isset($account['phoneNumber']) ? $account['phoneNumber'] : "";
    $gender = isset($account['gender']) ? $account['gender'] : "Male"; // Default to "Male" if not set
    $address = isset($account['address']) ? $account['address'] : "";
    $ic = isset($account['ic']) ? $account['ic'] : "";
    $birthday = isset($account['birthday']) ? $account['birthday'] : "";
    $username = isset($account['username']) ? $account['username'] : "";
    $password = isset($account['password']) ? $account['password'] : "";
    $confirmPassword = isset($account['confirmPassword']) ? $account['confirmPassword'] : "";

    // Clear account data from session
    unset($_SESSION['account']);
}

// Fetch any error message from session
$errorMsg = isset($_SESSION['errors']) ? $_SESSION['errors'] : "";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Sign Up</title>
    <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />

    <!-- CSS -->
    <link rel="stylesheet" href="../../assets/css/loginAndSignup.css">

    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="../../assets/js/showPassword.js"></script>
    <script src="/assets/js/blockInspect.js"></script>
    </head>

<body>
    <section class="container forms">

        <!-- Signup Form -->
        <div class="form signup">
            <div class="form-content">
                <header>Signup</header>
                <form action="../../controllers/signupController.php" method="post">

                    <div class="form-section">
                        <div class="left-form-section">
                            First Name
                            <div class="field input-field">
                                <input type="text" placeholder="First Name" class="input" name="firstName" id="firstName" required value="<?php echo htmlspecialchars($firstName); ?>">
                            </div>
                            Last Name
                            <div class="field input-field">
                                <input type="text" placeholder="Last Name" class="input" name="lastName" id="lastName" required value="<?php echo htmlspecialchars($lastName); ?>">
                            </div>
                            Email
                            <div class="field input-field">
                                <input type="email" placeholder="Email" class="input" name="gmail" id="gmail" readonly value="<?php echo htmlspecialchars($gmail); ?>">
                            </div>
                            Phone Number
                            <div class="field input-field">
                                <input type="tel" placeholder="Phone Number" class="input" name="phoneNumber" id="phoneNumber" required value="<?php echo htmlspecialchars($phoneNumber); ?>">
                            </div>
                            Gender
                            <select name="gender" id="gender" class="field input-field" required>
                                <option value="Male" <?php echo ($gender === "Male" ? "selected" : ""); ?>>Male</option>
                                <option value="Female" <?php echo ($gender === "Female" ? "selected" : ""); ?>>Female</option>
                                <option value="Other" <?php echo ($gender === "Other" ? "selected" : ""); ?>>Other</option>
                            </select>

                            <div style="padding-top:15px">
                                <label>
                                    <input type="radio" name="correctRadioButton" value="true" required>
                                    Yes, the entered information is correct
                                </label>
                            </div>
                        </div>

                        <div class="right-form-section">
                            Address
                            <div class="field input-field">
                                <input type="text" placeholder="Address" class="input" name="address" id="address" required value="<?php echo htmlspecialchars($address); ?>">
                            </div>
                            IC
                            <div class="field input-field">
                                <input type="text" placeholder="IC Number" class="input" name="ic" id="ic" required value="<?php echo htmlspecialchars($ic); ?>">
                            </div>
                            Birthday
                            <div class="field input-field">
                                <input type="date" placeholder="Birthday" class="input" name="birthday" id="birthday" required value="<?php echo htmlspecialchars($birthday); ?>">
                            </div>
                            Username
                            <div class="field input-field">
                                <input type="text" placeholder="Username" class="input" name="username" id="username" required value="<?php echo htmlspecialchars($username); ?>">
                            </div>
                            Password
                            <div class="field input-field">
                                <input type="password" placeholder="Password" class="password" name="password" id="password" value="<?=$password?>" required>
                            </div>
                            Confirm password
                            <div class="field input-field">
                                <input type="password" placeholder="Confirm password" class="password" name="confirmPassword" id="confirmPassword" value="<?=$confirmPassword?>" required>
                            </div>
                            <div>
                                <input type="checkbox" id="showPassword">
                                <label for="showPassword">Show Password</label>
                            </div>
                        </div>
                    </div>
                    <small style="color: red">Password length must be more than 6 and include at least 1 lower, upper, special, number character</small>

                    <div class="field button-field">
                        <button>Signup</button>
                    </div>
                </form>

                <div class="form-link">
                    <span>Already have an account? <a href="login.php" class="link login-link">Login</a></span>
                </div>
            </div>
        </div>

        <?php if (!empty($errorMsg)): ?>
            <div class="error-msg-box">
                <header>Error Messages</header>
                <?php
                $index = 1;
                foreach ($errorMsg as $message):
                ?>
                    <small style="color:red"><?php echo $index++ . ". " . htmlspecialchars($message); ?></small><br>
                <?php endforeach; ?>
            </div>
        <?php
            // Clear error message from session
            unset($_SESSION['errors']);
        endif;
        ?>
    </section>

    <script src="../../js/addStaff.js"></script>
</body>

</html>