<?php 
session_start();
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}
$products = $_SESSION['products'];
$user = $_SESSION['User'];
echo ("<h2>Xin chào $user !</h2>");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Product Grid</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="./css.css">
</head>
<body>
  <div div class="buttons">
        <button class="add-to-cart"><a href="./index.php">Đăng Xuất</a></button>
        <button class="more-info"><a href="./them.php">Thêm Sản Phẩm</a></button>
    </div>
  <div class="product-grid">
    <div class="product-card">
      <div class="badge">HOT</div>
      <img src="./tải xuống (1).jpg" alt="Product Image">
      <div class="product-info">
        <h4>Trân Trọng Chính Mình</h4>
        <div class="price">$199</div>
        <p class="description">sách hay vc mua lẹ đi không hết</p>
        <div class="buttons">
          <button class="add-to-cart">delete</button>
        </div>
      </div>
    </div>
    <div class="product-card">
      <div class="badge">HOT</div>
      <img src="./tải xuống.jpg" alt="Product Image">
      <div class="product-info">
        <h4>Bài Giảng Cuối Cùng</h4>
        <div class="price">$50</div>
        <p class="description">Muốn không bị ngu thì mua sách đi</p>
        <div class="buttons">
          <button class="add-to-cart">delete</button>
        </div>
      </div>
    </div>

  <?php foreach ($products as $index => $p): ?>
    <div class="product-card">
      <div class="badge">HOT</div>
      <img src="<?= $p['img'] ?>" alt="Product Image">
      <div class="product-info">
        <h4><?= $p['name'] ?></h4>
        <div class="price">$<?= $p['price'] ?></div>
        <p class="description"><?= $p['desc'] ?></p>
        <div class="buttons">
          <form method="POST" action="delete.php">
            <input type="hidden" name="index" value="<?= $index ?>">
            <div class="buttons">
          <button type="submit" class="add-to-cart">delete</button>
        </div>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?><br>

    
    
  </div>
</body>
</html>
