<?php
//mảng tuần tự 
$mang = array("bố lâm","vĩ đại");
echo $mang[0]; // in ra bố lâm
echo ("<br>");
print_r($mang); // in ra nhiều 
echo ("<br>");
//mảng kết hợp
$stu=[
    'ten' => "minh tuấn",
    'tuoi' => "19",
];
//mảng đa chiều
$stus=[
    ["aa","11","++"],
    ["bb","22","=="],
    ["cc","33","--"],
];
echo $stus[0][2];
echo ("<br>");
// count là hàm đếm số giá trị trong mảng
// in_Array() là hàm kiểm tra gia strij có tồn tại không
// array_push() là hàm thêm gia strij vào cuối mảng
// array_pop() là xóa phần tử cuối mảng
// array_merge() để gộp 2 mảng
$tp = ["hà nội ,","hà nam ,","tphcm ,","hải phòng ,","quảng ninh ,"];
foreach($tp as $t){
    echo $t;
}
echo ("<br>");
$ngu=[
    'ten' => "lâm",
    'tuoi' => 19,
    'lop' => "Web",
];
// echo "Bố ".$ngu['ten'] .$ngu['tuoi'] "tuổi học lớp ".$ngu['lop'];
$pros=[
    ["ten","11","++"],
    ["tuoi","22","=="],
    ["lop","33","--"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border=1>
    <tr>
        <th>tên</th>
        <th>tuổi</th>
        <th>lớp</th>
    </tr>
    <?php foreach($pros as $pro): ?>
    <tr>
        <td><?php echo $pro[0] ?></td>
        <td><?php echo $pro[1] ?></td>
        <td><?php echo $pro[2] ?></td>
    </tr>
    <?php endforeach;?>
    </table>
</body>
</html>