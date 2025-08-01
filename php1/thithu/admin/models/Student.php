<?php
class Student{
    public $conn;

    public function __construct(){
        $this->conn = connectDB();
    }
    public function all(){
        try {
            $sql = "SELECT * FROM courses ORDER BY id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            debug($e);
        }
    }
        public function find($id)
    {
        try {
            $sql = "SELECT * FROM courses WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([":id" => $id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            debug($e);
        }
    }


    public function create($name, $thumbnail ,$instructor_id, $duration , $price)
    {
        try {
            $sql = "INSERT INTO courses (name, thumbnail, instructor_id, duration, price) 
            VALUES (:name, :thumbnail, :instructor_id, :duration, :price)";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([":name" => $name, ':thumbnail' => $thumbnail, ':instructor_id' => $instructor_id,':duration' => $duration, ':price' => $price, ]);
        } catch (Exception $e) {
            debug($e);
        }
    }
}


?>