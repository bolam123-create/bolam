<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <table border="1">
        <thead>
            <tr>
                <th>xem</th>
                <th>giá trị</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($product as $field => $value): ?>
                <td><?php echo $field ?></td>
                <td><?php echo $value ?></td>
            <?php endforeach ?>
        </tbody>
    </table>
</body>

</html>