<!DOCTYPE html>
<html lang="en">

<head>
    <title>cliaen</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f0f2f5;
    color: #333;
    line-height: 1.6;
}

h1 {
    text-align: center;
    color: #e91e63;
    margin-top: 30px;
    font-size: 28px;
}

header {
    background-color: #2d2d2d;
    padding: 25px 0;
    text-align: center;
    font-size: 30px;
    color: white;
    font-weight: bold;
    letter-spacing: 1px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

nav {
    float: left;
    width: 25%;
    background: #ffffff;
    padding: 20px;
    min-height: 100%;
    border-right: 1px solid #ddd;
}

nav ul {
    list-style: none;
}

nav ul li {
    margin-bottom: 15px;
}

nav ul li a {
    text-decoration: none;
    color: #007BFF;
    font-weight: 500;
    transition: color 0.3s ease;
}

nav ul li a:hover {
    color: #0056b3;
}

article {
    float: left;
    width: 75%;
    padding: 30px;
    background-color: #ffffff;
}

section::after {
    content: "";
    display: table;
    clear: both;
}

footer {
    background-color: #2d2d2d;
    padding: 18px;
    text-align: center;
    color: white;
    margin-top: 40px;
    font-size: 14px;
}

.products {
    display: grid;
    grid-template-columns: repeat(4, 1fr); /* Chỉ 4 cột cố định */
    gap: 24px;
    margin-top: 20px;
}


.product-item {
    background-color: #ffffff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
}

.product-item img {
    max-width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 12px;
}

.product-item h3 {
    margin-top: 8px;
    font-size: 18px;
    color: #222;
}

.product-item h1 {
    color: #4CAF50;
    font-size: 20px;
    margin-bottom: 10px;
}
nav ul li {
    margin-bottom: 10px;
}

nav ul li a {
    font-size: 14px;
    padding: 6px 0;
    display: block;
}

nav {
    float: left;
    width: 15%;
    background: #ffffff;
    padding: 10px 15px;
    min-height: 100%;
    border-right: 1px solid #ddd;
}

@media (max-width: 768px) {
    nav,
    nav {
        width: 100%;
        border-right: none;
        border-bottom: 1px solid #ddd;
    }
    article {
        width: 100%;
        float: none;
    }

    .products {
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    }

    h1 {
        font-size: 24px;
    }

    header {
        font-size: 24px;
    }
}

    </style>
</head>

<body>

    <h1>Chào mừng đến với bình nguyên vô vọng!</h1>
    <br>

    <header>
        Product
    </header>

    <section>
        <nav>
            <ul>
                <li><a href="#">list 1</a></li>
                <li><a href="#">list 2</a></li>
                <li><a href="#">list 3</a></li>
            </ul>
        </nav>

        <article>
            <h2 style="color: #4CAF50; margin-bottom: 15px;">Danh sách sản phẩm</h2>
            <div class="products">
                <?php if (!empty($stopProductLates) && is_array($stopProductLates)) : ?>
                    <?php foreach ($stopProductLates as $item) : ?>
                        <div class="product-item">
                            <h1><?php echo $item['id'] ?></h1>
                            <img src="<?php echo $item['img'] ?>" alt="Product Image">
                            <h3><?php echo $item['name'] ?></h3>
                        </div>
                    <?php endforeach ?>
                <?php else : ?>
                    <p>Không có sản phẩm nào hiển thị</p>
                <?php endif; ?>
            </div>
        </article>
    </section>

    <footer>
        <p>Footer</p>
    </footer>

</body>

</html>
