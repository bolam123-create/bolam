<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng</title>
    <style>
        .order-detail {
            max-width: 600px;
            margin: 40px auto;
            font-family: Arial, sans-serif;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }

        .order-detail h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .order-detail img {
            max-width: 150px;
            margin-bottom: 15px;
        }

        .order-detail p {
            margin: 8px 0;
            line-height: 1.5;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #3498db;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .order-status {
            display: flex;
            justify-content: space-between;
            margin: 20px 0 30px;
            padding: 0;
            border-bottom: 2px solid #eee;
        }

        .step {
            flex: 1;
            text-align: center;
            padding: 10px 0;
            position: relative;
            font-weight: 500;
            font-size: 14px;
            color: #999;
            border-bottom: 3px solid transparent;
        }

        .step.active {
            color: #ee4d2d;
            border-bottom: 3px solid #ee4d2d;
        }

        .step:not(:last-child)::after {
            content: "";
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 20px;
            border-right: 1px solid #ddd;
        }
    </style>
</head>

<body>
    <div class="order-detail">
        <h2>🧾 Chi tiết đơn hàng</h2>
        <div class="order-status">
            <div class="step <?= in_array($order->status, ['Chờ xác nhận', 'Đang Giao Hàng', 'Đã Giao Hàng']) ? 'active' : '' ?>">
                🕓 Chờ xác nhận</div>
            <div class="step <?= in_array($order->status, ['Đang Giao Hàng', 'Đã Giao Hàng']) ? 'active' : '' ?>">🚚 Đang giao
            </div>
            <div class="step <?= $order->status == 'Đã Giao Hàng' ? 'active' : '' ?>">✅ Đã giao</div>
        </div>


        <td><img src="<?= BASE_URL . $order->image ?>" width="80"></td>
        <p><strong>Tên sản phẩm:</strong> <?= $order->name ?></p>
        <p><strong>Giá:</strong> <?= number_format($order->price) ?> VNĐ</p>
        <p><strong>Số lượng:</strong> <?= $order->quantity ?></p>
        <p><strong>Thành tiền:</strong> <?= number_format($order->price * $order->quantity) ?> VNĐ</p>
        <p><strong>Mô tả:</strong> <?= $order->description ?: 'Không có mô tả' ?></p>
        <p><strong>Ngày đặt:</strong> <?= date('d/m/Y - H:i:s', strtotime($order->order_date)) ?></p>
        <p><strong>Địa chỉ giao hàng:</strong> <?= $order->address ?: 'Chưa cung cấp' ?></p>
        <p><strong>Mã giảm giá:</strong> <?= $order->voucher ?: '-' ?></p>
        <p><strong>Trạng thái:</strong> <span style="color: orange;">Đang xử lý</span></p>

        <a href="{{ route('order') }}" class="back-link">← Quay lại danh sách đơn hàng</a>
    </div>
</body>

</html>