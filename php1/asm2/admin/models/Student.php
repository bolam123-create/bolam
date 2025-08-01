<?php
class Student{
    public $conn;

    public function __construct(){
        $this->conn = connectDB();
    }
    public function all(){
        try {
            $sql = "SELECT * FROM students ORDER BY id DESC";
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
            $sql = "SELECT * FROM students WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([":id" => $id]);
            return $stmt->fetch();
        } catch (Exception $e) {
            debug($e);
        }
    }

    public function delete($id)
    {
        try {
            $sql = "DELETE FROM students WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([":id" => $id]);
        } catch (Exception $e) {
            debug($e);
        }
    }

    public function create($name, $image ,$msv, $date , $phone, $email, $job_id, $home)
    {
        try {
            $sql = "INSERT INTO students (name, image, msv, date, phone, email, job_id, home) 
            VALUES (:name, :image, :msv, :date, :phone, :email, :job_id, :home)";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([":name" => $name, ':image' => $image, ':msv' => $msv,':date' => $date, ':phone' => $phone, ':email' => $email, ':job_id' => $job_id, ':home' => $home, ]);
        } catch (Exception $e) {
            debug($e);
        }
    }

    public function update($id, $name, $image, $msv, $date, $phone, $email, $job_id, $home)
{
    try {
        $sql = "UPDATE students 
                SET name = :name, image = :image, msv = :msv, date = :date, phone = :phone, email = :email, job_id = :job_id, home = :home 
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':image' => $image,
            ':msv' => $msv,
            ':date' => $date,
            ':phone' => $phone,
            ':email' => $email,
            ':job_id' => $job_id,
            ':home' => $home,
            ':id' => $id
        ]);
    } catch (Exception $e) {
        debug($e);
    }
}


}


?>