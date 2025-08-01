<?php
// top 5 sp mới nhất 
class product{
    public $conn;

    public function __construct(){
        $this->conn = connectDB();
    }
    public function getTop5ProductLatest(){
        try{
            $sql = "SELECT * FROM products ORDER BY id DESC LIMIT 12";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute();
            return $stmt ->fetchAll();

        }catch (Exception $e){
            debug($e);
        }
    }
}

?>