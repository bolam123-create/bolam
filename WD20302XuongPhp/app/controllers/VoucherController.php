<?php

namespace App\Controllers;

use App\Models\Voucher;
use App\Controllers\BaseController;

class VoucherController extends BaseController
{
    public function index()
    {
        $vouchers = Voucher::getAll();
        $this->render('admin.voucher_list', ['vouchers' => $vouchers]);
    }

    public function store()
    {
        $code = $_POST['code'];
        $discount = $_POST['discount'];
        Voucher::create($code, $discount);
        // header('Location: views/admin/voucher_list.blade.php');
        header("Location: " . route('admin/vouchers'));

    }

    public function delete($id)
    {
        Voucher::deleteById($id);
        // header('Location: index.php?route=admin/vouchers');
        header("Location: " . route('admin/vouchers'));

    }
}
?>