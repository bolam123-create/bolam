<?php
class dongGoi{
    private $name;

    public function setName($name){
        $this->name = $name;
    }

    public function getName(){
        return $this->name;
    }

}
$dongGoi = new dongGoi();
$dongGoi->setName("Hùng Hà Lam");
echo "Tôi tên là: ". $dongGoi->getName();
?>