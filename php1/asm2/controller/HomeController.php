<?php
class HomeController{
    public $modelStudent;

    public function __construct(){
        $this->modelStudent = new Student();
    }

    public function home(){
        $stopStudentLates = $this->modelStudent->getStudentLatest();

        require_once('./views/home.php');
    }
}
?>