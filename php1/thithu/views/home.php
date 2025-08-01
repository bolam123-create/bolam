
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Danh sách học sinh</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f3f7fa;
      color: #333;
    }

    header, footer {
      text-align: center;
      padding: 15px 0;
      background-color: #e0efff;
      color: #222;
      font-weight: bold;
    }

    h1 {
      text-align: center;
      color: #0077b6;
      margin-top: 20px;
    }

    .courses {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      padding: 20px;
    }

    .product-hs {
      background-color: #ffffff;
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 15px 20px;
      max-width: 300px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      text-align: left;
      transition: transform 0.3s ease;
    }

    .product-hs:hover {
      transform: scale(1.02);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .product-hs img {
      width: 100%;
      height: auto;
      border-radius: 8px;
      margin-bottom: 10px;
    }

    .product-hs h1 {
      font-size: 18px;
      color: #023e8a;
    }

    .product-hs h3 {
      font-size: 16px;
      color: #333;
      margin: 5px 0;
    }

    .product-hs span {
      font-weight: bold;
      color: #0077b6;
    }

    .username-banner {
      text-align: center;
      padding: 15px;
      background-color: #d0f0f9;
      color: #005f73;
      font-size: 20px;
      font-weight: bold;
    }

    .no-data {
      text-align: center;
      font-style: italic;
      color: #999;
      padding: 20px;
    }
  </style>
</head>
<body>

<h1>Danh sách học sinh</h1>

<section>
  <article>
    <div class="courses">
      <?php if (!empty($stopStudentLates) && is_array($stopStudentLates)) : ?>
        <?php foreach ($stopStudentLates as $hs) : ?>
          <div class="product-hs">
            <img src="./admin/<?= $hs['thumbnail'] ?>" alt="Ảnh học sinh">
            <h1>ID: <?= $hs['id'] ?></h1>
            <h3>Tên Khóa Học: <span><?= $hs['name'] ?></span></h3>
            <h3>Giảng Viên: <?= $hs['instructor_id'] ?></h3>
            <h3>Thời Lượng: <?= $hs['duration'] ?> phút</h3>
            <h3>Giá: <?= $hs['price'] ?> đ</h3>
          </div>
        <?php endforeach ?>
      <?php else : ?>
        <p class="no-data">Không có học sinh nào hiển thị</p>
      <?php endif; ?>
    </div>
  </article>
</section>

<footer>
  lâm
</footer>

</body>
</html>
