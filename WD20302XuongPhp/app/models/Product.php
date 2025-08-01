<?php
namespace App\Models;

class Product extends BaseModel
{
    protected $table = "products";


    public function getProduct()
    {
        $sql = "SELECT * FROM $this->table";
        $this->setQuery($sql);
        return $this->loadAllRows();
    }

    public function addProduct($id, $name, $image, $price, $description)
    {
        $sql = "INSERT INTO $this->table VALUES (?, ?, ?, ?, ?)";
        $this->setQuery($sql);
        return $this->execute([$id, $name, $image, $price, $description]);
    }

    public function detailProduct($id)
    {
        $sql = "SELECT * FROM $this->table WHERE id = ?";
        $this->setQuery($sql);
        return $this->loadRow([$id]);
    }
    public function updateProduct($id, $name, $image, $price, $description)
    {
        $sql = "UPDATE $this->table SET name = ?, image = ?, price = ?, description = ? WHERE id = ?";
        $this->setQuery($sql);
        return $this->execute([$name, $image, $price, $description, $id]);
    }

    public function deleteProduct($id)
    {
        $sql = "DELETE FROM $this->table WHERE id = ?";
        $this->setQuery($sql);
        return $this->execute([$id]);
    }

    public function getProductsByIds($id)
    {
        $sql = "SELECT * FROM products WHERE id IN ($id)";
        return $this->query($sql)->fetchAll();
    }




}



?>