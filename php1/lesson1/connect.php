<?php
$serverName = "localhost";
$userName = "root";
$passWord = "";
$dbname = "fly";

try {
    $conn = new PDO("mysql:host=$serverName; dbname=$dbname", $userName, $passWord);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối thành công";
} catch (PDOException $e) {
   echo "Kết nối không thành công ". $e->getMessage();
}

?>