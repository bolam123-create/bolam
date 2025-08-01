<?php
include "SinhVien.php";

$mangSinhVien = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hoTen = $_POST['hoTen'];
    $gioiTinh = $_POST['gioiTinh'];
    $ngaySinh = $_POST['ngaySinh'];
    $diemTB = $_POST['diemTB'];

    $sinhVien = new SinhVien();
    $sinhVien->__constructWithParams($hoTen, $gioiTinh, $ngaySinh, $diemTB);

    $mangSinhVien[] = $sinhVien;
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
    <table border="1">
    <tr>
        <th>Họ tên</th>
        <th>Giới tính</th>
        <th>Ngày sinh</th>
        <th>Điểm TB</th>
    </tr>
    <?php foreach ($mangSinhVien as $sv) { ?>
        <tr>
            <td><?php echo $sv->getHoTen(); ?></td>
            <td><?php echo $sv->getGioiTinh(); ?></td>
            <td><?php echo $sv->getNgaySinh(); ?></td>
            <td><?php echo $sv->getDiemTB(); ?></td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
