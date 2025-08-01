<?php   
require_once 'model/pro.php';
class HomeControler{
    public function index(){
        $productModel = new product();
        $products = $productModel->getAll();

        require 'view/list.php';
    }
}

?>