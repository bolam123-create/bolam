<?php
class Product
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    public function all()
    {
        try {
            $sql = "SELECT * FROM products ORDER BY id DESC";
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
            $sql = "SELECT * FROM products WHERE id = :id";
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
            $sql = "DELETE FROM products WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([":id" => $id]);
        } catch (Exception $e) {
            debug($e);
        }
    }

    public function create($name, $img)
    {
        try {
            $sql = "INSERT INTO products (name, img) VALUE (:name , :img)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([":name" => $name, ':img' => $img]);
        } catch (Exception $e) {
            debug($e);
        }
    }

    public function update($id, $name, $img)
    {
        try {
            $sql = "UPDATE products SET name = ?, img = ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$name, $img, $id]);
        } catch (Exception $e) {
            debug($e);
        }
    }
}

?>