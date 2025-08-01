<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
            <?php foreach ($book as $field => $value): ?>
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

    <a  href="<?= BASE_URL ?>?act=list-book">← Quay lại</a>
</body>

</html>