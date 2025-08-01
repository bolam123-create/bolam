<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f4f6f8;
    }

    .container {
      display: flex;
      min-height: 100vh;
    }

    .sidebar {
      width: 220px;
      background-color: #2c3e50;
      color: white;
      padding: 20px;
    }

    .sidebar h2 {
      color: #ecf0f1;
      margin-bottom: 20px;
    }

    .sidebar button {
      display: block;
      width: 100%;
      margin-bottom: 10px;
      padding: 12px;
      background-color: #34495e;
      color: white;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .sidebar button:hover {
      background-color: #1abc9c;
    }

    .content {
      flex: 1;
      padding: 30px;
    }

    h1 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 20px;
    }

    .add-button {
      margin-bottom: 20px;
      padding: 10px 16px;
      background-color: #27ae60;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      display: inline-block;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 14px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #2c3e50;
      color: white;
    }

    img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
    }

    .action-links a {
      display: inline-block;
      margin: 4px;
      padding: 6px 10px;
      font-size: 14px;
      border-radius: 4px;
      text-decoration: none;
      color: white;
    }

    .detail-link { background-color: #3498db; }
    .edit-link { background-color: #f39c12; }
    .delete-link { background-color: #e74c3c; }

    .detail-link:hover { background-color: #2980b9; }
    .edit-link:hover { background-color: #d68910; }
    .delete-link:hover { background-color: #c0392b; }

    .hidden {
      display: none;
    }

    .form-user {
      max-width: 400px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .form-user input {
      width: 100%;
      padding: 12px;
      margin-bottom: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .form-user button {
      width: 100%;
      padding: 12px;
      background-color: #2980b9;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
    }

    .form-user button:hover {
      background-color: #1c5980;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="sidebar">
    <h2>MENU</h2>
    <button onclick="showContent('products')">Products</button>
    <button onclick="showContent('user')">User</button>
  </div>

  <div class="content">
    <div id="products">
      <h1>PRODUCTS</h1>
      <a class="add-button" href="<?= BASE_URL_ADMIN ?>?act=product-create">+ Thêm sản phẩm</a>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Ảnh</th>
            <th>Tên</th>
            <th>Hành Động</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data as $item): ?>
          <tr>
            <td><?= $item['id'] ?></td>
            <td><img src="<?= $item['img'] ?>" alt=""></td>
            <td><?= $item['name'] ?></td>
            <td class="action-links">
              <a class="detail-link" href="<?= BASE_URL_ADMIN ?>?act=product-show&id=<?= $item['id'] ?>">Chi Tiết</a>
              <a class="edit-link" href="<?= BASE_URL_ADMIN ?>?act=product-edit&id=<?= $item['id'] ?>">Sửa</a>
              <a class="delete-link" href="<?= BASE_URL_ADMIN ?>?act=product-delete&id=<?= $item['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xoá?')">Xoá</a>
            </td>
          </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>

    <!-- USER -->
    <div id="user" class="hidden">
      <h1>Thông Tin Người Dùng</h1>
      <form class="form-user">
        <input type="text" placeholder="Tên người dùng" required />
        <input type="password" placeholder="Mật khẩu" required />
        <input type="file" accept="image/*" />
        <button type="submit">Đăng nhập</button>
      </form>
    </div>
  </div>
</div>

<script>
  function showContent(section) {
    document.getElementById('products').classList.add('hidden');
    document.getElementById('user').classList.add('hidden');
    document.getElementById(section).classList.remove('hidden');
  }
</script>

</body>
</html>
