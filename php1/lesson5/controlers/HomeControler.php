<?php   
require_once 'models/student.php';
class HomeControler{
    public function index(){
        $studentModel = new student();
        $students = $studentModel->getAll();

        require 'views/student_list.php';
    }
}

?>