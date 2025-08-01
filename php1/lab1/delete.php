<?php
session_start();
if (isset($_POST['index'])) {
    $index = $_POST['index'];
    unset($_SESSION['products'][$index]);
    $_SESSION['products'] = array_values($_SESSION['products']); // Reset lại key
}
header("Location: index.php");
