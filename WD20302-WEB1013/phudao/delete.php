<?php
require 'connect.php';
$id = $_GET['id'] ?? 0;
$sql = "DELETE FROM vatlieu WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
header("Location: index.php");
exit;
?>
