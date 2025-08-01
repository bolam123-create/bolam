<?php
class Student{
    public $conn;

    public function __construct(){
        $this->conn = connectDB();
    }
    public function getStudentLatest(){
        try{
            $sql = "SELECT * FROM students ORDER BY id DESC LIMIT 100";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute();
            return $stmt ->fetchAll();

        }catch (Exception $e){
            debug($e);
        }
    }
}

?>