
<?php
session_start();

require_once(__DIR__ . '/../../includes/utilities/generateUserId.php');
require_once(__DIR__ . '/../../includes/utilities/securityCheck.php');

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
checkIsAdmin($user);

//$errorMessages = $_SESSION['errors'];
// Clear errors after displaying
unset($_SESSION['errors']);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WOWPET | Manager Home Page</title>
  <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />
  <!-- CSS -->
  <link rel="stylesheet" href="../../assets/css/staffStyle.css" />
  <!-- Logo CSS -->
  <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet" />
</head>
<body id="AdminHomePage">
<?php include(__DIR__ . '/../../templates/manageNavBar.php'); ?>

    
    <div class="body-content">
        <div id="currentTime"></div>
        <!-- manager home page -->
        <section class="content" id="welcomeAdminMsg">
            <h1>Welcome back <?= htmlspecialchars($user['lastName']) ?> <?= htmlspecialchars($user['firstName']) ?>!</h1>
        </section>
        <div>
            <div class="suggestTasks">You may need to do the following tasks</div>
            <div class="adminHomeBtnDiv">
            <?php if($user['position'] == "Manager") { ?>
                <div class="shortcutButton"><a href="addStaff.php">Add Staff</a></div>
                <div class="shortcutButton"><a href="addProduct.php">Add Item</a></div>
                <div class="shortcutButton"><a href="salesReport.php">Sales Report</a></div>
                <?php } else { ?>
                <div class="shortcutButton longStfBtn"><a href="addCustomer.php">Add Customer</a></div>
                <div class="shortcutButton longStfBtn"><a href="addProduct.php">Add Item</a></div>
                <div class="shortcutButton longStfBtn"><a href="orderListing.php">Order Listing</a></div>
                <?php } ?>
            </div>
        </div>
    </div>
    

          <script src="../../assets/js/adminDarkMode.js"></script>
            <script>
    // Function to update time every second
    function updateTime() {
      var currentTimeElement = document.getElementById("currentTime");
      var currentTime = new Date();
      var hours = currentTime.getHours();
      var minutes = currentTime.getMinutes();
      var seconds = currentTime.getSeconds();
      // Add leading zeros if needed
      hours = (hours < 10 ? "0" : "") + hours;
      minutes = (minutes < 10 ? "0" : "") + minutes;
      seconds = (seconds < 10 ? "0" : "") + seconds;
      // Display the current time
      currentTimeElement.textContent = "Malaysia Time : " + hours + ":" + minutes + ":" + seconds + "";
    }
    // Call updateTime initially to avoid delay
    updateTime();
    // Call updateTime every second
    setInterval(updateTime, 1000);
  </script>
</body>
</html>