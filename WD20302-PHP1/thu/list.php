<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="<?php  BASE_URL ?>?act=create-php">THEM</a>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Cover image</th>
            <th>author name</th>
            <th>publisher</th>
            <th>publish date</th>
            <th>action</th>
        </tr>
        <?php foreach ($data AS $item) :   ?>
            <tr>
                <td><?= $item['id'] ?></td>
                <td><?= $item['title'] ?></td>
                <td><?= $item['cover_image'] ?></td>
                <td><?= $item['author_name'] ?></td>
                <td><?= $item['publisher'] ?></td>
                <td><?= $item['publish_date'] ?></td>
            </tr>
        <?php endforeach;  ?>
    </table>
</body>
</html>