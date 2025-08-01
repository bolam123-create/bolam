<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin</title>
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
            <th>Giảng Viên</th>
            <th>Thời Lượng</th>
            <th>Giá Tiền</th>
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
                <a class="delete-link" href="<?= BASE_URL_ADMIN ?>?act=student-delete&id=<?= $hs['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn xoá?')">Xoá</a>
              </td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
