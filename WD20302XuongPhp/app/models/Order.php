<?php
namespace App\Models;

class Order extends BaseModel
{
    protected $table = "orders";


    public function create($product_id, $quantity, $order_date, $address, $voucher)
    {
        $sql = "INSERT INTO {$this->table} (product_id, quantity, order_date, address, voucher) VALUES (?, ?, ?, ?,?)";
        $this->setQuery($sql);
        return $this->execute([$product_id, $quantity, $order_date, $address, $voucher]);
    }

    public static function getAllWithProduct(): mixed
    {
        $sql = "SELECT orders.*, products.name, products.image, products.price 
            FROM orders 
            JOIN products ON orders.product_id = products.id 
            ORDER BY orders.order_date DESC";

        $model = new self();
        $model->setQuery($sql);
        return $model->loadAllRows();
    }

    public static function getRevenueByDate(): mixed
    {
        $sql = "SELECT DATE(order_date) as date, 
                   SUM(products.price * orders.quantity) as total
            FROM orders 
            JOIN products ON orders.product_id = products.id
            GROUP BY DATE(order_date)
            ORDER BY DATE(order_date) DESC";

        $model = new self();
        $model->setQuery($sql);
        return $model->loadAllRows();
    }

   public static function getDetailById($id): mixed
{
    $sql = "SELECT orders.*, products.name, products.image, products.price, products.description
            FROM orders
            JOIN products ON orders.product_id = products.id
            WHERE orders.id = ?";
    $model = new self();
    $model->setQuery($sql);
    return $model->loadRow([$id]);
}



}


?>