<?php
$host = "localhost";
$user = "root";
$pass = "";
$database = "stu";

$conn = new mysqli($host, $user, $pass, $database);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? null;
    $email = $_POST['email'] ?? null;
    $raw_password = $_POST['password'] ?? null;

    if ($name && $email && $raw_password) {
        $password = md5(trim($raw_password));

        $stmt = $conn->prepare("INSERT INTO admin (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);

        if ($stmt->execute()) {
            header('location: user_login.php');
        } else {
            echo "Lỗi: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Vui lòng nhập đầy đủ thông tin.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng kí thông tin người dùng</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8f0e3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background: #fff8e1;
            padding: 30px 40px;
            border: 2px solid gold;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        h2 {
            color: #7b1e3b;
            margin-bottom: 20px;
            text-align: center;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 12px;
            color: #7b1e3b;
        }
        input {
            width: 93%;
            padding: 10px ;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 20px;
            padding: 10px 30px;
            width: 100%;
            background: #922b21;
            color: gold;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: gold;
            color: #7b1e3b;
        }
        .error {
            color: red;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="login-container">
            <h2>Bạn chưa có tài khoản ?</h2>
        <form method="POST">
            <label for="">Tên Đăng Kí:</label>
            <input type="text" name="name" id="name" required>
            <label for="ư">Mật khẩu:</label>
            <input type="password" name="password" id="password" required>
            <label for="">Email:</label>
            <input type="email" name="email" id="email" required>      
            <button type="submit">Đăng Kí</button>
        </form>
    </div>
</body>
</html>
