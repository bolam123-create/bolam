<?php 



$listPlane = [
    [
        'Id' => "001",
        'di' => 'Hà Nội',
        'den' => 'Đà Nẵng',
        'tong' => 300,
        'bat_dau' => '2025-07-01',
        'ket_thuc' => '2025-07-02',
    ],
    [
        'Id' => "002",
        'di' => 'Hà Nội',
        'den' => 'TP Hồ Chí Minh',
        'tong' => 310,
        'bat_dau' => '2025-05-18',
        'ket_thuc' => '2025-05-20',
    ],
    [
        'Id' => "003",
        'di' => 'Hà Nam',
        'den' => 'Đà Nẵng',
        'tong' => 200,
        'bat_dau' => '2025-02-02',
        'ket_thuc' => '2025-02-06',
    ],
    [
        'Id' => "004",
        'di' => 'Hòa Bình',
        'den' => 'Quảng Ninh',
        'tong' => 120,
        'bat_dau' => '2025-04-06',
        'ket_thuc' => '2025-04-09',
    ],
    [
        'Id' => "001",
        'di' => 'Hà Nội',
        'den' => 'Nha Trang',
        'tong' => 370,
        'bat_dau' => '2025-05-20',
        'ket_thuc' => '2025-05-22',
    ],
];
$sta = 0;
$sto = 0;
if (isset($_POST['submit'])) {
    $sta = $_POST['sta'];
    $sto = $_POST['sto'];
    var_dump($_POST['sta']);
}

$nay = date('d/m/Y');
echo "Ngày hôm nay là ngày " .$nay;
?>
<form action="" method="POST">
    Ngày Bắt Đầu <input type="date" name="sta"><br>
    Ngày Kết Thúc <input type="date" name="sto"><br>
    <input type="submit" name="submit" value="Tìm Kiếm">
</form>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border=10>
    <tr>
        <th>Số Hiệu Chuyến Bay</th>
        <th>Nơi Đi</th>
        <th>Nơi Đến</th>
        <th>Tổng Khách Hàng</th>
        <th>Thời Gian Đi</th>
        <th>Thời Gian Đến</th>
    </tr>
    <?php foreach($listPlane as $key => $bay){
        $mau = '';
        if ($bay['bat_dau'] == $sta && $bay['ket_thuc'] == $sto) {
            $mau = "green";
        }
        ?>
    <tr bgcolor="<?php echo $mau ; ?>">
        <td><?php echo $bay['Id'] ?></td>
        <td><?php echo $bay['di'] ?></td>
        <td><?php echo $bay['den'] ?></td>
        <td><?php echo $bay['tong'] ?></td>
        <td><?php echo $bay['bat_dau'] ?></td>
        <td><?php echo $bay['ket_thuc'] ?></td>
    </tr>
    <?php }?>
    </table>
</body>
</html>