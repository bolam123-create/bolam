<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chi tiết học sinh</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #fffaf0;
      color: #4b2e2e;
      margin: 0;
      padding: 0;
    }

    h1 {
      text-align: center;
      color: #800000;
      margin-top: 30px;
    }

    table {
      margin: 30px auto;
      width: 80%;
      border-collapse: collapse;
      background-color: #fff;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      border: 3px double gold;
    }

    th, td {
      padding: 12px 20px;
      border: 1px solid #ddd;
      text-align: left;
    }

    th {
      background-color: #7b1e3b;
      color: gold;
      font-weight: bold;
    }

    td {
      font-size: 16px;
    }

    .back-button {
      display: block;
      width: 200px;
      margin: 0 auto 40px;
      padding: 12px 0;
      background-color: #b22222;
      color: gold;
      text-align: center;
      text-decoration: none;
      font-weight: bold;
      border-radius: 8px;
      border: 2px solid gold;
      transition: 0.3s ease;
    }

    .back-button:hover {
      background-color: gold;
      color: #7b1e3b;
    }

    .image-preview {
      max-width: 150px;
      max-height: 150px;
      object-fit: cover;
      border: 3px solid gold;
      border-radius: 10px;
    }
  </style>
</head>
<body>

  <h1>Chi tiết học sinh</h1>

  <table>
    <thead>
      <tr>
        <th>Thuộc tính</th>
        <th>Giá trị</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($product as $field => $value): ?>
        <tr>
          <td><?= htmlspecialchars($field) ?></td>
          <td>
            <?php if ($field === 'image'): ?>
              <img class="image-preview" src="<?= htmlspecialchars($value) ?>" alt="Ảnh học sinh">
            <?php else: ?>
              <?= htmlspecialchars($value) ?>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach ?>
    </tbody>
  </table>

  <a class="back-button" href="<?= BASE_URL_ADMIN ?>?act=list-student">← Quay lại danh sách</a>

</body>
</html>
