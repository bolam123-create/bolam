<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông Tin Người Dùng</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f4f8;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .user-card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 320px;
            width: 100%;
        }

        .user-card img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #4CAF50;
            margin-bottom: 20px;
        }

        .user-card h2 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }

        .user-card p {
            margin-top: 10px;
            color: #555;
            font-size: 16px;
        }

        .user-card .email {
            color: #888;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="user-card">
        <img src="https://i.pravatar.cc/150?img=3" alt="Ảnh đại diện người dùng">
        <h2>Lâm Nguyễn</h2>
        <p class="email">lamlam206.lam@gmail.com</p>
    </div>
</body>
</html>
