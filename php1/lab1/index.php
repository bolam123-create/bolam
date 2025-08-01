<?php  
session_start();
$tenn ="lam";
$mkk ="123";
if(!empty($_POST['ten']) && !empty($_POST['mk'])){
    $ten = $_POST['ten'];
    $mk = $_POST['mk'];
    if ($ten === $tenn && $mk === $mkk) {
        $_SESSION["User"] = $ten;
        header('Location: trangchu.php');
    }else{
        echo "<script>alert('Sai rồi');</script>";
    }
}else{
    echo "<script>alert('Vui lòng điền đầy đủ thông tin đăng nhập');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css2.css">
</head>
<body>
    <form action="" method=post>
        <label for="">Tên Đăng Nhập</label>
        <input type="text" name="ten"><br>
        <label for="">Mật Khẩu</label>
        <input type="text" name="mk">
        <input type="submit" value="login">
    </form>
</body>
</html>