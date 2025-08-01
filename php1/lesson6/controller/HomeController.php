<?php
class HomeController{
    public $modelProduct;

    public function __construct(){
        $this->modelProduct = new Product();
    }

    public function home(){
        $stopProductLates = $this->modelProduct->getTop5ProductLatest();

        require_once('./view/home.php');
    }
    
}


?>