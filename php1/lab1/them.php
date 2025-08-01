<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['desc'];
    $img = "uploads/" . $_FILES['img']['name'];

    // Lưu ảnh vào thư mục uploads/
    move_uploaded_file($_FILES['img']['tmp_name'], $img);

    $_SESSION['products'][] = [
        "name" => $name,
        "price" => $price,
        "desc" => $desc,
        "img" => $img
    ];

    header("Location: index.php");
    exit();
}
?>

<form method="POST" enctype="multipart/form-data">
    Tên sản phẩm: <input type="text" name="name" required><br>
    Giá: <input type="text" name="price" required><br>
    Mô tả: <input type="text" name="desc" required><br>
    Ảnh: <input type="file" name="img" required><br>
    <button type="submit">Thêm</button>
</form>
