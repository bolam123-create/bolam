<?php
namespace App\Controllers;

use App\Models\Order;
use App\Controllers\BaseController;

class AdminRevenueController extends BaseController
{
    public function index()
    {
        $revenues = Order::getRevenueByDate();
        $this->render('admin.revenue', ['revenues' => $revenues]);
    }
}
?>