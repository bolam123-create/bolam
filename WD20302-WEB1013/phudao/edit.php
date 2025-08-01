<?php
require 'connect.php';
$id = $_GET['id'] ?? 0;

$sql = "SELECT * FROM vatlieu WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $imageName = $row['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "img/";
        if (!is_dir($targetDir)) mkdir($targetDir);
        $imageName = $targetDir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $imageName);
    }

    $sql = "UPDATE vatlieu SET ten_vat_lieu=?, don_vi_tinh=?, gia_nhap=?, gia_ban=?, so_luong_ton=?, nha_cung_cap=?, ngay_nhap=?, image=?, ghi_chu=? WHERE id=?";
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
        $_POST['ghi_chu'],
        $id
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
    <form method="post" enctype="multipart/form-data" style="max-width:500px;">
    <label>Tên vật liệu: <input name="ten_vat_lieu" value="<?= ($row['ten_vat_lieu']) ?>" required autofocus></label><br>
    <label>Đơn vị tính: <input name="don_vi_tinh" value="<?= ($row['don_vi_tinh']) ?>" required></label><br>
    <label>Giá nhập: <input type="number" name="gia_nhap" value="<?= $row['gia_nhap'] ?>" step="0.01" required></label><br>
    <label>Giá bán: <input type="number" name="gia_ban" value="<?= $row['gia_ban'] ?>" step="0.01" required></label><br>
    <label>Số lượng tồn: <input type="number" name="so_luong_ton" value="<?= $row['so_luong_ton'] ?>" required></label><br>
    <label>Nhà cung cấp: <input name="nha_cung_cap" value="<?= ($row['nha_cung_cap']) ?>" required></label><br>
    <label>Ngày nhập: <input type="date" name="ngay_nhap" value="<?= $row['ngay_nhap'] ?>" required></label><br>
    <label>Ảnh: <input type="file" name="image" accept="image/*"></label>
    <?php if($row['image']): ?>
        <img src="<?= ($row['image']) ?>" width="60">
    <?php endif; ?>
    <br>
    <label>Ghi chú: <textarea name="ghi_chu"><?= ($row['ghi_chu']) ?></textarea></label><br>
    <button type="submit">Cập nhật</button>
</form>
<a href="index.php">Quay lại</a>
</body>
</html>
