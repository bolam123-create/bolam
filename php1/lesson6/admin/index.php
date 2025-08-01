<?php

require_once('../commons/env.php');
require_once('../commons/function.php');

require_once('./controller/DashboardController.php');
require_once('./controller/ProductsController.php');

require_once('./models/Product.php');

$act = $_GET['act'] ?? '/';

match ($act) {
    '/' => (new DashboardController())->dashboard(),
    'list-product' => (new ProductsController())->list(),
    'product-create' => (new ProductsController())->create(),
    'product-edit' => (new ProductsController())->edit($_GET['id']),
    'product-show' => (new ProductsController())->show($_GET['id']),
    'product-delete' => (new ProductsController())->delete($_GET['id']),
};

?>
