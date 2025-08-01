<?php  
class Author{
    public $conn;
    public function __construct(){
        $this->conn = connectDB();
    }
    public function all(){
        try{
            $sql = "SELECT * FROM authors ORDER BY id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch(Exception $e){
            debug($e);
        }
    }
}


?>