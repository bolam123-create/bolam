<?php
require 'connect.php';
$sql = "SELECT * FROM vatlieu";
$stmt = $conn->prepare($sql);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="create.php">Thêm vật liệu</a>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Tên vật liệu</th>
        <th>Đơn vị</th>
        <th>Giá nhập</th>
        <th>Giá bán</th>
        <th>Số lượng</th>
        <th>Nhà cung cấp</th>
        <th>Ngày nhập</th>
        <th>Ảnh</th>
        <th>Ghi chú</th>
        <th>Hành động</th>
    </tr>
    <?php foreach($data as $vl): ?>
    <tr>
        <td><?= $vl['id'] ?></td>
        <td><?= $vl['ten_vat_lieu'] ?></td>
        <td><?= $vl['don_vi_tinh'] ?></td>
        <td><?= $vl['gia_nhap'] ?></td>
        <td><?= $vl['gia_ban'] ?></td>
        <td><?= $vl['so_luong_ton'] ?></td>
        <td><?= $vl['nha_cung_cap'] ?></td>
        <td><?= $vl['ngay_nhap'] ?></td>
        <td><img src="./<?= ($vl['image']) ?>" width="60"></td>
        <td><?= $vl['ghi_chu'] ?></td>
        <td>
            <a href="edit.php?id=<?= $vl['id'] ?>">Sửa</a> | 
            <a href="delete.php?id=<?= $vl['id'] ?>" onclick="return confirm('Xóa thật chứ?')">Xóa</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>