<?php
class Book
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }


    public function all(){
        try {
            $sql = "SELECT books.*, authors.name AS author_name
            FROM books
            LEFT JOIN authors on books.author_id = authors.id";
            $stmt = $this->conn->prepare($sql);

            $stmt->execute();

            return $stmt->fetchAll();
            
        } catch (Exception $e) {
            debug($e);
        }
    }

    public function insert($title, $cover_image, $author_id, $publisher, $publish_date){
        try {
            $sql = "INSERT INTO books (title, cover_image, author_id, publisher, publish_date) 
            VALUES (:title, :cover_image, :author_id, :publisher, :publish_date)";
                  $stmt = $this->conn->prepare($sql);

                  $stmt->execute([
                    ":title" => $title,
                    ":cover_image" => $cover_image,
                    ":author_id" => $author_id,
                    ":publisher" => $publisher,
                    ":publish_date" => $publish_date,
                ]);
            } catch (Exception $e) {
                debug($e);
            }
    }

    public function delete($id){
        try{
            $sql = "DELETE FROM books WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([":id" => $id]);
            return $stmt->fetchAll();
        } catch(Exception $e){
            debug($e);
        }
    }
}


?>