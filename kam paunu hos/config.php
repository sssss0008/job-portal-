<?php
ob_start();
session_start();

$conn = mysqli_connect("localhost", "root", "", "kamp");
if(!$conn) {
    die("<h1>Database Connection Failed!</h1>");
}

define('BASE_URL', 'http://localhost/kam-paunu-hos');
define('ESEWA_URL', 'https://rc-epay.esewa.com.np/api/epay/main/v2/form');
define('ESEWA_PRODUCT_CODE', 'EPAYTEST');
define('ESEWA_SECRET_KEY', '8gBm/:&EnhH.1/q(');
define('SUCCESS_URL', BASE_URL.'/payments/esewa_success.php');
define('FAILURE_URL', BASE_URL.'/payments/esewa_failure.php');

function redirect_if_not_logged_in() {
    if(!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit();
    }
}
?>