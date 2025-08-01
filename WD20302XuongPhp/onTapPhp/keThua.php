<?php
class DongVan{
    public function phatTiengKeu(){
        echo "Động vật kêu";
    }
}

class Dog extends DongVan{
    public function sua(){
        echo "Chó sửa ăng ẳng";
    }
}

$dog = new Dog();
$dog->phatTiengKeu();
$dog->sua();


?>