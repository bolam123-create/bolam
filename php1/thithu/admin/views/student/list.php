<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin</title>
  <style>
    /* Reset mặc định */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: Arial, sans-serif;
}

/* Tổng thể */
body {
  background-color: #f5f5f5;
  color: #333;
}

/* Container chính */
.container {
  display: flex;
  min-height: 100vh;
}

/* Sidebar */
.sidebar {
  width: 220px;
  background-color: #2c3e50;
  padding: 20px;
  color: #fff;
}

.sidebar h2 {
  font-size: 20px;
  margin-bottom: 20px;
}

.sidebar button {
  display: block;
  width: 100%;
  margin-bottom: 10px;
  padding: 10px;
  background-color: #34495e;
  border: none;
  color: white;
  cursor: pointer;
  border-radius: 4px;
  transition: background-color 0.3s;
}

.sidebar button:hover {
  background-color: #1abc9c;
}

/* Phần nội dung chính */
.content {
  flex: 1;
  padding: 20px;
  background-color: #ecf0f1;
}

.content h1 {
  margin-bottom: 20px;
}

/* Bảng dữ liệu */
table {
  width: 100%;
  border-collapse: collapse;
  background-color: white;
  border-radius: 8px;
  overflow: hidden;
}

th, td {
  padding: 12px 15px;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

th {
  background-color: #3498db;
  color: white;
}

td img {
  max-width: 60px;
  border-radius: 4px;
}

/* Hành động */
.action-links a {
  margin-right: 10px;
  text-decoration: none;
  padding: 6px 10px;
  border-radius: 4px;
  font-size: 14px;
}

.detail-link {
  background-color: #2980b9;
  color: white;
}

.edit-link {
  background-color: #f39c12;
  color: white;
}

.delete-link {
  background-color: #e74c3c;
  color: white;
}

.action-links a:hover {
  opacity: 0.8;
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
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($data as $hs): ?>
            <tr>
              <td><?= $hs['id'] ?></td>
              <td><?= $hs['name'] ?></td>
              <td><img src="<?= $hs['thumbnail'] ?>" alt=""></td>
              <td><?= $hs['instructor_id'] ?></td>
              <td><?= $hs['duration'] ?></td>
              <td><?= $hs['price'] ?></td>
              <td class="action-links">
                <a class="detail-link" href="<?= BASE_URL_ADMIN ?>?act=student-show&id=<?= $hs['id'] ?>">Chi Tiết</a>
                <a class="edit-link" href="<?= BASE_URL_ADMIN ?>?act=student-edit&id=<?= $hs['id'] ?>">Sửa</a>
              </td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
