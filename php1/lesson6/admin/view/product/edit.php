<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm</title>
</head>
<body>
    <h1>Sửa sản phẩm</h1>
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="">Name</label>
        <input type="text" name="name" value="<?= $product['name'] ?>"><br>

        <label for="">Image</label>
        <input type="file" name="img"><br>
        <img src="<?= $product['img'] ?>" width="300" height="300"><br>

        <input type="hidden" name="img_cu" value="<?= $product['img'] ?>">

        <button type="submit">Lưu</button>
    </form>
</body>
</html>
