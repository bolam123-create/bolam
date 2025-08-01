<?php
class ProductsController
{
    public $modelProduct;
    public function __construct()
    {
        $this->modelProduct = new Product();
    }
    public function list()
    {
        $data = $this->modelProduct->All();

        require_once "./view/product/list.php";
    }
    public function show($id)
    {
        $product = $this->modelProduct->find($id); 
        if (empty($product)) {
            debug("404");
        }
        require_once "./view/product/show.php";

    }
    public function delete($id)
    {
        $this->modelProduct->delete($id);
        header("Location: " . BASE_URL_ADMIN . "?act=list-product");
        exit();
    }
    public function create()
    {
        if (!empty($_POST)) {
            $dest = 'img/' . basename($_FILES['img']['name']);
            $temp = $_FILES['img']['tmp_name'];
            move_uploaded_file($temp, $dest);
            $image = $dest;
            $this->modelProduct->create($_POST['name'], $image);
        }
        require_once "./view/product/create.php";

    }
    public function edit($id){
    if (!empty($_POST)) {
        $product = $this->modelProduct->find($id);
        if (!$product) {
            debug("404");
        }

        $image = $product['img'];
        if (!empty($_FILES['img']['name'])) {
            $dest = 'img' . basename($_FILES['img']['name']);
            $temp = $_FILES['img']['tmp_name'];
            move_uploaded_file($temp, $dest);
            $image = $dest;
        }

        $this->modelProduct->update($id, $_POST['name'], $image);
        header("Location: " . BASE_URL_ADMIN . "?act=list-product");
        exit();
    }

    $product = $this->modelProduct->find($id);
    if (empty($product)) {
        debug("404");
    }
    require_once "./view/product/edit.php";
}

}



?>