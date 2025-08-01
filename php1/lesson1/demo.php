<?php

$ten = "nguyễn việt hùng";
$namSinh = "2006";
$gioiTinh = 0;
$tuoi = date('y')-$namSinh;
$xung = ($gioiTinh == 1) ? "ông":"bà";

echo"$xung $ten nam nay $tuoi tuoi";

?>