<?php
$server = "localhost";
$username = "root";
$password = ""; 
$database = "phudao";

try {
    $conn = new PDO("mysql:host=$server; dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối thành công";
} catch (PDOException $e) {
   echo "Kết nối không thành công ". $e->getMessage();
}

?>