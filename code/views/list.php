<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="<?= BASE_URL?>?act=create-book">Thêm</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Tite</th>
            <th>Cover image</th>
            <th>author name</th>
            <th>publisher</th>
            <th>publish date</th>
            <th>action</th>
        </tr>
        <?php foreach ($data as $item):?>
        <tr>
            <td><?= $item['id']?></td>
            <td><?= $item['title']?></td>
            <td><img src="<?= $item['cover_image']?>" height="100" alt=""></td>
            <td><?= $item['author_name']?></td>
            <td><?= $item['publisher']?></td>
            <td><?= $item['publish_date']?></td>
            <td>
                <a href="<?= BASE_URL ?>?act=delete-book&id"<?=$item['id']?>>Xóa</a>
                <a href="<?= BASE_URL ?>?act=update-book&id"<?=$item['id']?>>sửa</a>
        </td>
        </tr>
        <?php endforeach;?>
    </table>
</body>
</html>