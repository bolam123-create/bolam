@extends('layout.main')
@section('content')
    <h2>📦 Quản lý đơn hàng</h2>
<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Sản phẩm</th>
            <th>Ảnh</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Thành tiền</th>
            <th>Ngày đặt</th>
            <th>Địa chỉ</th>
            <th>Mã giảm</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
        <tr>
            <td><?= $order->id ?></td>
            <td><?= $order->name ?></td>
            <td><img src="<?= BASE_URL . $order->image ?>" width="40"></td>
            <td><?= number_format($order->price) ?> VNĐ</td>
            <td><?= $order->quantity ?></td>
            <td><?= number_format($order->price * $order->quantity) ?> VNĐ</td>
            <td><?= date('d/m/Y H:i:s', strtotime($order->order_date)) ?></td>
            <td><?= $order->address ?: 'Chưa cung cấp' ?></td>
            <td><?= $order->voucher ?: '-' ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
@endsection
