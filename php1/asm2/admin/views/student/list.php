<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin</title>
  <style>
    body {
      margin: 0;
      font-family: 'Georgia', serif;
      background-color: #fdf5e6;
    }

    .container {
      display: flex;
      flex-direction: row;
      min-height: 100vh;
      width: 100%;
    }

    .sidebar {
      width: 240px;
      background: linear-gradient(180deg, #7b1e3b, #4b0f1b);
      color: #f1c40f;
      padding: 24px 16px;
      box-shadow: 4px 0 10px rgba(0, 0, 0, 0.2);
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 24px;
      font-weight: bold;
      font-size: 20px;
    }

    .sidebar button {
      width: 100%;
      margin-bottom: 12px;
      padding: 12px;
      background: #922b21;
      color: #f7dc6f;
      border: 1px solid gold;
      border-radius: 6px;
      font-size: 15px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .sidebar button:hover {
      background: gold;
      color: #7b1e3b;
      font-weight: bold;
    }

    .content {
      flex-grow: 1;
      padding: 40px 30px;
      background: #fffbea;
    }

    h1 {
      text-align: center;
      color: #7b1e3b;
      margin-bottom: 30px;
      font-weight: bold;
      text-shadow: 1px 1px 0 #f1c40f;
      font-size: 32px;
    }

    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      background: #fffef0;
      border: 3px double gold;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }

    thead th {
      background: linear-gradient(to right, #7b1e3b, #922b21);
      color: gold;
      padding: 16px 10px;
      text-transform: uppercase;
      font-weight: bold;
      font-size: 15px;
      text-shadow: 1px 1px 1px #000;
    }

    tbody td {
      padding: 14px 10px;
      border-bottom: 1px solid #f1c40f;
      text-align: center;
      font-size: 14px;
      color: #4b2e2e;
    }

    tbody tr:nth-child(even) {
      background: #fffaf0;
    }

    tbody tr:nth-child(odd) {
      background: #fff6e5;
    }

    img {
      width: 70px;
      height: 70px;
      object-fit: cover;
      border-radius: 10px;
      border: 2px solid gold;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .action-links a {
      display: inline-block;
      margin: 2px;
      padding: 6px 12px;
      font-size: 13px;
      border-radius: 6px;
      text-decoration: none;
      color: white;
      font-weight: bold;
      box-shadow: 0 1px 3px rgba(0,0,0,0.2);
      transition: 0.2s ease;
    }

    .detail-link { background-color: #d35400; }
    .detail-link:hover { background-color: #b03a00; }

    .edit-link { background-color: #b7950b; }
    .edit-link:hover { background-color: #9a7d0a; }

    .delete-link { background-color: #c0392b; }
    .delete-link:hover { background-color: #922b21; }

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
  </style>
</head>

<body>
  <div class="container">
    <div class="sidebar">
      <h2>MENU</h2>
      <button onclick="window.location.href='<?= BASE_URL_ADMIN ?>?act=list-student'">STUDENTS</button>
      <button onclick="window.location.href='<?= BASE_URL_ADMIN ?>?act=student-create'">THÊM HỌC VIÊN</button>
    </div>

    <div class="content">
      <h1>STUDENTS</h1>

      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Ảnh</th>
            <th>MSV</th>
            <th>Ngày sinh</th>
            <th>Điện thoại</th>
            <th>Email</th>
            <th>Mã nghề</th>
            <th>Quê quán</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data as $hs): ?>
            <tr>
              <td><?= $hs['id'] ?></td>
              <td><?= $hs['name'] ?></td>
              <td><img src="<?= $hs['image'] ?>" alt=""></td>
              <td><?= $hs['msv'] ?></td>
              <td><?= $hs['date'] ?></td>
              <td><?= $hs['phone'] ?></td>
              <td><?= $hs['email'] ?></td>
              <td><?= $hs['job_id'] ?></td>
              <td><?= $hs['home'] ?></td>
              <td class="action-links">
                <a class="detail-link" href="<?= BASE_URL_ADMIN ?>?act=student-show&id=<?= $hs['id'] ?>">Chi Tiết</a>
                <a class="edit-link" href="<?= BASE_URL_ADMIN ?>?act=student-edit&id=<?= $hs['id'] ?>">Sửa</a>
                <a class="delete-link" href="<?= BASE_URL_ADMIN ?>?act=student-delete&id=<?= $hs['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xoá?')">Xoá</a>
              </td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>

      <div class="logout">
        <a href="../logout.php">Đăng xuất</a>
      </div>
    </div>
  </div>
</body>
</html>
