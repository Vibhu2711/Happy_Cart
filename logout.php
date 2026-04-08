<?php 
session_start();

// destroy session
session_unset();
session_destroy();

// delete cookie
if (isset($_COOKIE['sessionid'])) {
    setcookie('sessionid', '', time() - 3600, '/');
}

// OPTIONAL: delete cart from DB
include 'conn.php';
$cookie = $_COOKIE['sessionid'] ?? '';

if($cookie != ''){
    $conn->query("DELETE FROM res_addtocart_master WHERE sessionid=$cookie");
}

header("Location: signin.php");
exit();
?>
