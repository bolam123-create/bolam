<?php
$manga = ['a' => 1,'b' => 2,'c' => 3,'d' => 4,'e' => 5,'f' => 6];
foreach($manga as $vitri => $phantu){
    echo $vitri. "=>" .$phantu. "<br>";
}
echo ("<hr>");
$sv=[
    [
        'ten' => "lâm",
        'tuoi' => 001,
        'lop' => "web",
    ],
    [
        'ten' => "bố lâm vĩ đại",
        'tuoi' => 002,
        'lop' => "uk",
    ],
    [
        'ten' => "chim",
        'tuoi' => 003,
        'lop' => "zái",
    ],
];
echo $sv [1]['ten'];
echo ("<br>");
echo ("<hr>");
for ($i=0; $i < count($sv); $i++) {
    echo "Lần lặp ". $i + 1 . ' tên ' . $sv[$i]["ten"];
    echo ("<br>");
};
echo ("<hr>");

$Giang_Vien=[
    [
        'ten' => "Nguyễn Văn A",
        'Ma_GV' => 'A123',
        'Nam_Sinh' => 1990,
        'Luong' => 10,
    ],
    [
        'ten' => "Nguyễn Văn B",
        'Ma_GV' => 'B123',
        'Nam_Sinh' => 2000,
        'Luong' => 60,
    ],
    [
        'ten' => "Nguyễn Văn C",
        'Ma_GV' => 'C123',
        'Nam_Sinh' => 1997,
        'Luong' => 120,
    ],
    [
        'ten' => "Nguyễn Văn D",
        'Ma_GV' => 'D123',
        'Nam_Sinh' => 1989,
        'Luong' => 20,
    ],
    [
        'ten' => "Nguyễn Văn E",
        'Ma_GV' => 'E123',
        'Nam_Sinh' => 1992,
        'Luong' => 40,
    ],
];


$max = 0;
$min = 0;
if (isset($_POST['gửi'])) {
    $max = $_POST['max'];
    $min = $_POST['min'];
}
?>
<form action="" method="POST">
    Min <input type="text" name="min"><br>
    Max <input type="text" name="max"><br>
    <input type="submit" name="gửi" value="gửi">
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
        <th>Tên</th>
        <th>mã Giảng Viên</th>
        <th>Tuổi</th>
        <th>Lương</th>
    </tr>
    <?php foreach($Giang_Vien as $key => $GV){
        $mau = '';
        if ($GV['Luong'] >= $min && $GV['Luong'] <= $max) {
            $mau = "red";
        }
        ?>
    <tr bgcolor="<?php echo $mau ; ?>">
        <td><?php echo $GV['ten'] ?></td>
        <td><?php echo $GV['Ma_GV'] ?></td>
        <td><?php echo date('20y') - $GV['Nam_Sinh'] ?></td>
        <td><?php echo $GV['Luong'] ?></td>
    </tr>
    <?php }?>
    </table>
</body>
</html>