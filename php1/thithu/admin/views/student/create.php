<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Thêm học sinh</title>
</head>
<body>

  <h1>Thêm học sinh mới</h1>

  <form action="" method="POST" enctype="multipart/form-data">
    <label for="">Họ tên</label>
    <input type="text" name="name">

    <label for="">Ảnh mô phỏng</label>
    <input type="file" name="thumbnail">

    <label for="">Mã giảng viên</label>
    <input type="text" name="instructor_id">

    <label for="">thời gian</label>
    <input type="number" name="duration">

    <label for="">giá</label>
    <input type="number" name="price">

    <button type="submit">Thêm học sinh</button>
  </form>

</body>
</html>
