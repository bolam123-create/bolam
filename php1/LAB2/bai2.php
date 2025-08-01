<?php
class Product {
    public $name;
    public $price;
    public $quantity;

    public function setName($name) {
        $this->name = $name;
    }
    public function setPrice($price) {
        $this->price = $price;
    }
    public function setQuantity($quantity) {
        $this->quantity = $quantity;
    }
    public function getInfo() {
        return "ten : " . $this->name . "<br>" .
               "so luong: " . $this->price . "<br>" .
               "don gia: " . $this->quantity;
    }
    public function calculateTotal() {
        return $this->price * $this->quantity;
    }
}

$product = new Product();
$product->setName("iPhone X");
$product->setPrice(10 );
$product->setQuantity(69);

echo $product->getInfo() . "<br>";
echo "tien: $" . $product->calculateTotal();
?>
