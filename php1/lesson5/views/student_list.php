<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>danh sách sinh viên</h1>
    <table border=1> 
        <tr>
            <th>Tên</th>
            <th>Mã</th>
            <th>Năm Sinh</th>
            <th>Lương</th>
        </tr>
        <?php foreach($students as $student): ?>
        <tr>
            <td><?php echo $student['ten']?></td>
            <td><?php echo $student['Ma_SV']?></td>
            <td><?php echo $student['Nam_Sinh']?></td>
            <td><?php echo $student['Luong']?></td>
        </tr>
        <?php endforeach;?>
    </table>
</body>
</html>