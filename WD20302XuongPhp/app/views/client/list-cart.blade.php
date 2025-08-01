<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>🛒 Giỏ hàng của bạn</h2>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($cartItems)): ?>
            <form action="<?= route('checkout') ?>" method="post">
                <table class="table table-bordered mt-4">
                    <thead>
                        <tr>
                            <th>Ảnh</th>
                            <th>Tên sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $total = 0; ?>
                        <?php foreach ($cartItems as $item): ?>
                            <tr>
                                <td><img src="<?= BASE_URL . $item['image'] ?>" width="80"></td>
                                <td><?= htmlspecialchars($item['name']) ?></td>
                                <td><?= number_format($item['price']) ?>₫</td>
                                <td><?= $item['quantity'] ?></td>
                                <td><?= number_format($item['price'] * $item['quantity']) ?>₫</td>
                            </tr>
                            <?php $total += $item['price'] * $item['quantity']; ?>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="4" class="text-end"><strong>Tổng tiền:</strong></td>
                            <td><strong><?= number_format($total) ?>₫</strong></td>
                        </tr>
                    </tbody>
                </table>

                <button type="submit" name="dat_hang" class="btn btn-success mt-4 w-100">Đặt hàng</button>
            </form>
        <?php else: ?>
            <div class="alert alert-info">Bạn chưa có sản phẩm nào trong giỏ hàng.</div>
        <?php endif; ?>

        <a href="<?= route('/') ?>" class="btn btn-secondary mt-3">← Tiếp tục mua sắm</a>
    </div>
</body>
</html>
