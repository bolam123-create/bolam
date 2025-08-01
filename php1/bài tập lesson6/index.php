<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "products";

try {
    $conn = new PDO("mysql:host=$server;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "
        SELECT 
            `tên`,
            `giá`,
            `số lượng`
        FROM 
            products
        ORDER BY 
            `số lượng` DESC
        LIMIT 5
    ";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $topProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>5 sản phẩm</h2>";
    echo "<table border='1'";
    echo "<tr><th>Tên sản phẩm</th><th>Giá</th><th>Số lượng</th></tr>";

    foreach ($topProducts as $product) {
        echo "<tr>";
        echo "<td>{$product['tên']}</td>";
        echo "<td>{$product['giá']}</td>";
        echo "<td>{$product['số lượng']}</td>";
        echo "</tr>";
    }

    echo "</table>";
} catch (PDOException $e) {
    echo "Kết nối không thành công: " . $e->getMessage();
}
?>
