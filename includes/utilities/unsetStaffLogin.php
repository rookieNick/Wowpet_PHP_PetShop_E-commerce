<?php
require_once(__DIR__.'/../database/userDA.php');

function unsetStaffLogin($id, $password) {
    
    $userDA = new userDA();
    $unsetStaff = $userDA->loginUnsetStaffValidation($id, $password);
    if($unsetStaff){
        $_SESSION['user'] = $unsetStaff;
        header("Location: /views/admin/staffEditProfile.php");
        exit;
    }
}
?>
