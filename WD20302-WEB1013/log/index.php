<?php
require_once('../commons/env.php');
require_once('../commons/function.php');

require_once('./controller/DashboardController.php');
require_once('./controller/StudentController.php');

require_once('./models/Student.php');

$act = $_GET['act'] ?? '/';

match ($act) {
    '/' => (new DashboardController())->dashboard(),
    // 'list-student' => (new StudentController())->list(),
    // 'student-create' => (new StudentController())->create(),
    // 'student-edit' => (new StudentController())->edit($_GET['id']),
    // 'student-show' => (new StudentController())->show($_GET['id']),
    // 'student-delete' => (new StudentController())->delete($_GET['id']),
};

?>
