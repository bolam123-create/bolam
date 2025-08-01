<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// require_once file common
require_once('./commons/env.php');
require_once('./commons/function.php');

require_once('./controllers/BookController.php');
require_once('./models/Book.php');
require_once('./models/Author.php');

// route
$act = $_GET['act'] ?? 'list-book'; 

match ($act) {
    'list-book' => (new BookController())->list(),
    'create-book' => (new BookController())->create(),
    'delete-book' => (new BookController())->delete($_GET['id']),
    // 'update-book' => (new BookController())->update($_GET['id']),

    default => notFound(),
};
