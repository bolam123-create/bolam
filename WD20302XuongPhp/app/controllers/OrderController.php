<?php
namespace App\Controllers;

use App\Models\Order;
use App\Controllers\BaseController;

class OrderController extends BaseController
{
    public function showOrders()
    {
        $orders = Order::getAllWithProduct();
        $this->render('client.order', ['orders' => $orders]);
    }

    public function orderDetail($id)
    {
        $order = Order::getDetailById($id);
        $this->render('client.order_detail', ['order' => $order]);
    }





}
