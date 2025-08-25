<?php
session_start();
$requirePosition = $_SESSION['requirePosition'] ?? '';
unset($_SESSION['requirePosition']);

?>

<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <link rel="stylesheet" href="../../assets/css/onlyAdmin.css" />
        <title>WOWPET | Access Denied</title>
        <link rel="icon" type="image/png" href="../../assets/images/logo3.png"/>
    </head>
    <body>
        <div class="access-denied-message">
            <h1>Access Denied</h1>
            <?php if($requirePosition && ($requirePosition === "Staff" || $requirePosition === "Manager" )) {?>
                <p>This page can only be accessed by administrators.</p>
            <?php } else { ?>
                <p>This page can only be accessed by registered account.</p>
            <?php } ?>
            <p>Please login to access.</p>
            <button type="submit" class="onlyAdminbtn onlyAdminbtn-primary" onclick="redirectToLogin()">CONFIRM</button>
        </div>
    </body>
</html>
<script>
    function redirectToLogin() {
        window.location.href = "/views/auth/login.php";
    }
</script>