<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng của bạn</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .container {
            width: 90%;
            margin: 30px auto;
            font-family: Arial, sans-serif;
        }

        .section-title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
            display: flex;
            align-items: center;
        }

        .section-title::before {
            content: "🧾";
            margin-right: 10px;
            font-size: 30px;
        }

        table.order-table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.05);
        }

        table.order-table th,
        table.order-table td {
            border: 1px solid #dee2e6;
            padding: 12px 10px;
            text-align: center;
        }

        table.order-table th {
            background-color: #e9ecef;
            color: #333;
            font-weight: bold;
        }

        .product-img {
            max-width: 80px;
            height: auto;
            border-radius: 6px;
        }

        .text-right {
            text-align: right;
            padding-right: 15px;
        }

        .cart-buttons {
            display: flex;
            justify-content: flex-end;
            margin-top: 15px;
        }

        .btn-continue {
            background-color: #6c757d;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .btn-continue:hover {
            background-color: #5a6268;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="section-title">Đơn hàng của bạn</h2>
        <table class="order-table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Hình ảnh</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Ngày đặt</th>
                    <th>Địa chỉ</th>
                    <th>Mã giảm</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= $order->name ?></td>
                    <td><img src="<?= BASE_URL . $order->image ?>" width="80"></td>
                    <td><?= number_format($order->price) ?> VNĐ</td>
                    <td><?= $order->quantity ?></td>
                    <td><?= date('d/m/Y - H:i:s', strtotime($order->order_date)) ?></td>
                    <td><?= !empty($order->address) ? $order->address : 'Chưa cung cấp' ?></td>
                    <td><?= !empty($order->voucher) ? $order->voucher : '-' ?></td>
                    <td><?= $order->status ?></td>
                    <td>
                        <a href="{{ route('order-detail/' . $order->id) }}" class="btn btn-primary">Xem chi tiết</a>
                    </td>

                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-buttons">
            <a href="index.php" class="btn-continue">← Tiếp tục mua sắm</a>
        </div>
    </div>
</body>

</html>