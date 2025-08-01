<?php
include 'book.php';

$book1 = new book("Dái","100","to");
$book1 = new book("abc","200","de");

echo $book1 -> getDetail();
echo "<br>";
echo $book2 -> getDetail();
?>