<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thêm học sinh</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Playfair Display', serif;
      background: linear-gradient(to bottom, #fff9e6, #fceabb);
      color: #4b2e2e;
    }

    h1 {
      text-align: center;
      margin-top: 30px;
      font-size: 40px;
      color: #800000;
      text-shadow: 1px 1px 0 gold;
    }

    form {
      max-width: 600px;
      margin: 40px auto;
      padding: 30px;
      background: #fffaf0;
      border: 4px double gold;
      border-radius: 20px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.15);
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
      color: #922b21;
      margin-top: 20px;
    }

    input[type="text"],
    input[type="file"] {
      width: 100%;
      padding: 12px;
      border: 2px solid #b22222;
      border-radius: 8px;
      background-color: #fff9ec;
      font-size: 16px;
      box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    input[type="file"] {
      padding: 8px;
    }

    button {
      margin-top: 30px;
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
      background: gold;
      color: #800000;
      transform: scale(1.02);
    }

  </style>
</head>
<body>

  <h1>Thêm học sinh mới</h1>

  <form action="" method="POST" enctype="multipart/form-data">
    <label for="">Họ tên</label>
    <input type="text" name="name">

    <label for="">Ảnh đại diện</label>
    <input type="file" name="image">

    <label for="">Mã sinh viên (MSV)</label>
    <input type="text" name="msv">

    <label for="">Ngày sinh</label>
    <input type="date" name="date">

    <label for="">Số điện thoại</label>
    <input type="text" name="phone">

    <label for="">Email</label>
    <input type="text" name="email">

    <label for="">Mã nghề</label>
    <input type="text" name="job_id">

    <label for="">Quê quán</label>
    <input type="text" name="home">

    <button type="submit">Thêm học sinh</button>
  </form>

</body>
</html>
