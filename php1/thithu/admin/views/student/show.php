<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chi tiết học sinh</title>
<style>
  body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background-color: #f7f9fc;
    color: #333;
  }

  h1 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 30px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 30px;
    background-color: #fff;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  }

  th, td {
    padding: 12px 15px;
    border: 1px solid #dee2e6;
    text-align: left;
  }

  th {
    background-color: #2980b9;
    color: white;
    text-transform: uppercase;
  }

  tr:nth-child(even) {
    background-color: #f2f2f2;
  }

  .image-preview {
    max-width: 150px;
    height: auto;
    border-radius: 5px;
    border: 1px solid #ccc;
  }

  .back-button {
    display: inline-block;
    padding: 10px 15px;
    background-color: #3498db;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: background-color 0.3s ease;
  }

  .back-button:hover {
    background-color: #2980b9;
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
            <?php if ($field === 'thumbnail'): ?>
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
