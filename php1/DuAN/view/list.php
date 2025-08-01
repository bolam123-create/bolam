<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Danh Sách Sản Phẩm</h2>
    <table border=1> 
        <tr>
            <th>Tên</th>
            <th>giá</th>
            <th>hạn sử dụng</th>
            <th>mã sp</th>
            <th>nơi sản xuất</th>
            <th>công dụng</th>
        </tr>
        <?php foreach($products as $product): ?>
        <tr>
            <td><?php echo $product['ten']?></td>
            <td><?php echo $product['gia']?></td>
            <td><?php echo $product['han_su_dung']?></td>
            <td><?php echo $product['masp']?></td>
            <td><?php echo $product['noisanxuat']?></td>
            <td><?php echo $product['congdung']?></td>
        </tr>
        <?php endforeach;?>
    </table>
</body>
</html>