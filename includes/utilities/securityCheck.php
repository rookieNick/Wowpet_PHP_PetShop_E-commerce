<?php


require_once(__DIR__.'/../database/userDA.php');

function checkIsLogin($user) {
    if(!$user || ($user['position'] !== "Manager" && $user['position'] !== "Staff" && $user['position'] !== "Customer")){
        $_SESSION['requirePosition'] = "guess";
        header("Location: /views/auth/accessBlocked.php");
        exit;
    }
}

function checkIsStaff($user) {
    if($user && $user['position'] !== "Staff"){
        $_SESSION['requirePosition'] = "Staff";
        header("Location: /views/auth/accessBlocked.php");
        exit;
    }
    else if(!$user){
        $_SESSION['requirePosition'] = "guess";
        header("Location: /views/auth/accessBlocked.php");
        exit;
    }
}

function checkIsCustomer($user) {
    if($user && $user['position'] !== "Customer"){
        $_SESSION['requirePosition'] = "Customer";
        header("Location: /views/auth/accessBlocked.php");
        exit;
    }
    else if(!$user){
        $_SESSION['requirePosition'] = "guess";
        header("Location: /views/auth/accessBlocked.php");
        exit;
    }
}

function checkIsManager($user) {
    if($user && $user['position'] !== "Manager"){
        $_SESSION['requirePosition'] = "Manager";
        header("Location: /views/auth/accessBlocked.php");
        exit;
    }
    else if(!$user){
        $_SESSION['requirePosition'] = "guess";
        header("Location: /views/auth/accessBlocked.php");
        exit;
    }
}

function checkIsAdmin($user) {
    if($user && ($user['position'] !== "Manager" && $user['position'] !== "Staff" )){
        $_SESSION['requirePosition'] = "Staff";
        header("Location: /views/auth/accessBlocked.php");
        exit;
    }
    else if(!$user){
        $_SESSION['requirePosition'] = "guess";
        header("Location: /views/auth/accessBlocked.php");
        exit;
    }
}

?>
