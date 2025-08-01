<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$username = $_SESSION['user_logged'] ?? null;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Danh sách học sinh hoàng gia</title>
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@500&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Playfair Display', serif;
      background: linear-gradient(to bottom, #fdf6e3, #f8efd4);
      color: #4b2e2e;
    }

    h1 {
      background: linear-gradient(to right, #800000, #b22222);
      padding: 30px;
      text-align: center;
      color: gold;
      font-size: 48px;
      font-family: 'Great Vibes', cursive;
      text-shadow: 2px 2px 6px #000;
      border-bottom: 6px double gold;
      margin: 0;
    }

    nav ul {
      display: flex;
      list-style: none;
      padding: 0;
      justify-content: center;
      background: #b22222;
      margin: 0;
    }

    nav ul li {
      margin: 0 15px;
    }

    nav ul li a {
      color: gold;
      text-decoration: none;
      font-weight: bold;
      padding: 15px;
      display: block;
      transition: background 0.3s;
    }
.logout {
      text-align: right;
      margin-top: 20px;
    }

    .logout a {
      padding: 10px 20px;
      background-color: #c0392b;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
    }

    .logout a:hover {
      background-color: #922b21;
    }
    nav ul li a:hover {
      background: #800000;
      border-radius: 10px;
    }

    .login-link {
      text-align: center;
      margin-top: 20px;
    }

    .login-link a {
      padding: 12px 24px;
      background-color: #922b21;
      color: #f7dc6f;
      border: 1px solid gold;
      border-radius: 6px;
      font-size: 16px;
      font-weight: bold;
      text-decoration: none;
      box-shadow: 0 2px 6px rgba(0,0,0,0.2);
      transition: 0.3s;
    }

    .login-link a:hover {
      background-color: gold;
      color: #7b241c;
    }

    .stu {
      max-width: 1200px;
      margin: 40px auto;
      display: flex;
      flex-direction: column;
      gap: 40px;
    }

    .product-hs {
      display: flex;
      flex-wrap: wrap;
      background: #fff8e1;
      border: 5px double gold;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(139, 0, 0, 0.3);
      overflow: hidden;
      position: relative;
      padding: 20px;
      gap: 20px;
    }

    .product-hs::before {
      content: "\1F451";
      position: absolute;
      top: 10px;
      right: 20px;
      font-size: 60px;
      color: rgba(218, 165, 32, 0.2);
    }

    .product-hs img {
      width: 180px;
      height: 180px;
      object-fit: cover;
      border-radius: 15px;
      border: 5px solid gold;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.2);
    }

    .product-hs h1 {
      font-size: 32px;
      font-weight: bold;
      margin: 8px;
      padding: 14px 24px;
      background: #fff4d2;
      border-left: 6px solid #b22222;
      border-radius: 8px;
      flex: 1 1 300px;
      box-shadow: inset 0 0 5px rgba(0,0,0,0.1);
    }

    .product-hs h3 {
      margin: 8px;
      padding: 10px 20px;
      background: #fff4d2;
      border-left: 6px solid #b22222;
      border-radius: 8px;
      flex: 1 1 300px;
      box-shadow: inset 0 0 5px rgba(0,0,0,0.1);
      font-size: 18px;
    }

    .product-hs h3 span {
      display: block;
      font-size: 28px;
      font-weight: bold;
      margin-top: 4px;
      color: #800000;
    }

    footer {
      background: #800000;
      color: gold;
      text-align: center;
      padding: 20px;
      font-family: 'Playfair Display', serif;
      border-top: 4px double gold;
    }
  </style>
</head>
<body>
<?php if ($username): ?>
    <div style="text-align:center; padding: 10px; font-weight:bold; color: #7b1e3b; font-size: 20px;">
        Xin chào <?= htmlspecialchars($username) ?>!
    </div>
<?php endif; ?>

  <h1>Danh sách học sinh hoàng gia</h1>

  <nav>
    <ul>
      <li><a href="#">Lớp 1</a></li>
      <li><a href="#">Lớp 2</a></li>
      <li><a href="#">Lớp 3</a></li>
    </ul>
  </nav>
  <section>
    <article>
      <div class="stu">
        <?php if (!empty($stopStudentLates) && is_array($stopStudentLates)) : ?>
          <?php foreach ($stopStudentLates as $hs) : ?>
            <div class="product-hs">
              <img src="./admin/<?= $hs['image'] ?>" alt="">
              <h1>ID: <?php echo $hs['id'] ?></h1>
              <h3>Tên: <span><?php echo $hs['name'] ?></span></h3>
              <h3>MSV: <?php echo $hs['msv'] ?></h3>
              <h3>Ngày sinh: <?php echo $hs['date'] ?></h3>
              <h3>Điện thoại: <?php echo $hs['phone'] ?></h3>
              <h3>Email: <?php echo $hs['email'] ?></h3>
              <h3>Mã nghề: <?php echo $hs['job_id'] ?></h3>
              <h3>Quê quán: <?php echo $hs['home'] ?></h3>
            </div>
          <?php endforeach ?>
        <?php else : ?>
          <p style="text-align:center;">Không có học sinh nào hiển thị</p>
        <?php endif; ?>
      </div>
    </article>
  </section>
<div class="login-link">
    <a href="login.php">Đăng nhập quản trị</a>
  </div>     
<br>
  <footer>
    &copy; 2025 Trường THPT Hoàng Gia
  </footer>
</body>
</html>
