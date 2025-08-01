<?php
namespace App\Controllers;

use App\Models\Order;
use App\Controllers\BaseController;

class AdminOrderController extends BaseController
{
    public function index()
    {
        $orders = Order::getAllWithProduct();
        $this->render('admin.order_list', ['orders' => $orders]);
    }
}

?>