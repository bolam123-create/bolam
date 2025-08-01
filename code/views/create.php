<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="">Title</label>
        <input type="text" name="title"><br>
        <label for="">cover_image</label>
        <input type="file" name="cover_image"><br>
        <label for="">author</label>
        <select name="author_id">
            <?php foreach ($authors as $author):?>
            <option value="<?= $author['id'] ?>"><?= $author['name'] ?></option>
            <?php endforeach;?>
        </select><br>
        <label for="">publisher</label>
        <input type="text" name="publisher"><br>
        <label for="">publisher date</label>
        <input type="date" name="publish_date"><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>