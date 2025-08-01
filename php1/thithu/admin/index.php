<?php
require_once('../commons/env.php');
require_once('../commons/function.php');

require_once('./controllers/DashboardController.php');
require_once('./controllers/StudentController.php');

require_once('./models/Student.php');

$act = $_GET['act'] ?? '/';

match ($act) {
    '/' => (new DashboardController())->dashboard(),
    'list-student' => (new StudentController())->list(),
    'student-create' => (new StudentController())->create(),
    'student-show' => (new StudentController())->show($_GET['id']),

};

?>
