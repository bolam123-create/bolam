<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Danh sách yêu thích</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="container mt-5">
        <h2>💖 Danh sách yêu thích</h2>

        <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= $_SESSION['success'];
    unset($_SESSION['success']); ?>
        </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error'];
    unset($_SESSION['error']); ?>
        </div>
        <?php endif; ?>

        <?php if (empty($likes)): ?>
        <div class="alert alert-info">Bạn chưa có sản phẩm nào trong danh sách yêu thích.</div>
        <?php else: ?>
        <table class="table table-bordered mt-4">
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php    foreach ($likes as $item): ?>
                <tr>
                    <td><img src="<?= BASE_URL . $item['image'] ?>" width="80"></td>
                    <td><?= $item['name'] ?></td>
                    <td><?= number_format($item['price']) ?>đ</td>
                    <td>
                        <form action="<?= BASE_URL . 'like/remove' ?>" method="post">
                            <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                            <button class="btn btn-danger btn-sm">Xoá</button>
                        </form>

                    </td>
                </tr>
                <?php    endforeach; ?>

            </tbody>
        </table>
        <?php endif; ?>

        <a href="<?= route('/') ?>" class="btn btn-secondary mt-3">← Tiếp tục mua sắm</a>

    </div>
</body>

</html>