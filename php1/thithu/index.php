<?php
require_once('./commons/env.php');
require_once('./commons/function.php');

require_once('./controllers/HomeController.php');

require_once('./models/student.php');



$act = $_GET['act'] ?? '/';
match ($act) {
    '/' =>(new HomeController())->home() ,
     default => die ("404 Not Found"),
}
?>