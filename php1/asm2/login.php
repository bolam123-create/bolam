<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === 'lâm' && $password === '123') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: ./admin/index.php?act=list-student");
        exit();
    } else {
        $error = "Sai tên đăng nhập hoặc mật khẩu!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập quản trị</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Playfair Display', serif;
            background: linear-gradient(to bottom, #fff9e6, #fceabb);
            color: #4b2e2e;
        }

        .login-box {
            max-width: 500px;
            margin: 100px auto;
            background: #fffdf5;
            padding: 30px;
            border: 4px double gold;
            border-radius: 16px;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            color: #800000;
            margin-bottom: 20px;
            text-shadow: 1px 1px 0 gold;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #922b21;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 2px solid #b22222;
            border-radius: 8px;
            background-color: #fff9ec;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(to right, #b22222, #800000);
            color: gold;
            font-size: 18px;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            transition: 0.3s ease;
        }

        button:hover {
            background-color: gold;
            color: #7b241c;
            transform: scale(1.02);
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Đăng nhập vào khu vực quản trị</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="username">Tên đăng nhập:</label>
        <input type="text" name="username" id="username" required>

        <label for="password">Mật khẩu:</label>
        <input type="password" name="password" id="password" required>

        <button type="submit">Đăng nhập</button>
    </form>
</div>

</body>
</html>
