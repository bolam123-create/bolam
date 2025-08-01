<?php

namespace App\Models;

use App\Models\BaseModel;

class Voucher extends BaseModel
{
    protected $table = 'vouchers';

    public static function getAll(): mixed
    {
        $sql = "SELECT * FROM vouchers ORDER BY created_at DESC";
        $model = new self();
        $model->setQuery($sql);
        return $model->loadAllRows();
    }

    public static function create($code, $discount)
    {
        $sql = "INSERT INTO vouchers (code, discount) VALUES (?, ?)";
        $model = new self();
        $model->setQuery($sql);
        return $model->execute([$code, $discount]);
    }

    public static function deleteById($id)
    {
        $sql = "DELETE FROM vouchers WHERE id = ?";
        $model = new self();
        $model->setQuery($sql);
        return $model->execute([$id]);
    }
}
?>