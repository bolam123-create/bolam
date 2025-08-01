<?php
session_start();
if (!isset($_SESSION['user_logged'])) {
    header("Location: user_login.php");
    exit();
}








require_once('./commons/env.php');
require_once('./commons/function.php');

require_once('./controller/HomeController.php');

require_once('./models/product.php');



$act = $_GET['act'] ?? '/';
match ($act) {
    '/' =>(new HomeController())->home() ,
     default => die ("404 Not Found"),
}
?>