<?php
require 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $imageName = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "img/";
        if (!is_dir($targetDir)) mkdir($targetDir);
        $imageName = $targetDir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $imageName);
    }

    $sql = "INSERT INTO vatlieu 
        (ten_vat_lieu, don_vi_tinh, gia_nhap, gia_ban, so_luong_ton, nha_cung_cap, ngay_nhap, image, ghi_chu)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        $_POST['ten_vat_lieu'],
        $_POST['don_vi_tinh'],
        $_POST['gia_nhap'],
        $_POST['gia_ban'],
        $_POST['so_luong_ton'],
        $_POST['nha_cung_cap'],
        $_POST['ngay_nhap'],
        $imageName,
        $_POST['ghi_chu']
    ]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
    Tên vật liệu: <input name="ten_vat_lieu" required><br>
    Đơn vị tính: <input name="don_vi_tinh" required><br>
    Giá nhập: <input type="number" name="gia_nhap" step="0.01" required><br>
    Giá bán: <input type="number" name="gia_ban" step="0.01" required><br>
    Số lượng tồn: <input type="number" name="so_luong_ton" required><br>
    Nhà cung cấp: <input name="nha_cung_cap" required><br>
    Ngày nhập: <input type="date" name="ngay_nhap" required><br>
    Ảnh: <input type="file" name="image" accept="image/*"><br>
    Ghi chú: <textarea name="ghi_chu"></textarea><br>
    <button type="submit">Thêm</button>
</form>
<a href="index.php">Quay lại</a>

</body>
</html>