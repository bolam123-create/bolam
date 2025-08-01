<?php

use Phroute\Phroute\RouteCollector;

$url = !isset($_GET['url']) ? "/" : $_GET['url'];
try {
    $router = new RouteCollector();

    // filter check đăng nhập
    $router->filter('auth', function () {
        if (!isset($_SESSION['auth']) || empty($_SESSION['auth'])) {
            header('location: ' . BASE_URL . 'login');
            die;
        }
    });

    // khu vực cần quan tâm -----------
    // bắt đầu định nghĩa ra các đường dẫn
    $router->get('/', [App\Controllers\HomeController::class, 'index']);  // Trang chủ

    $router->get('list-product', [App\Controllers\ProductController::class, 'index']);  // Trang chủ
    $router->get('add-product', [App\Controllers\ProductController::class, 'addProduct']);
    $router->post('post-product', [App\Controllers\ProductController::class, 'postProduct']);
    $router->get('detail-product/{id}', [App\Controllers\ProductController::class, 'detail']);
    $router->post('edit-product/{id}', [App\Controllers\ProductController::class, 'editProduct']);
    $router->get('delete-product/{id}', [App\Controllers\ProductController::class, 'delete']);

    // card
    $router->get('cart', [App\Controllers\CartController::class, 'showCart']);
    $router->post('add-to-cart/{id}', [App\Controllers\CartController::class, 'add']);
    $router->post('checkout', [App\Controllers\CartController::class, 'checkout']);

    // Like 
    $router->post(route: 'add-to-like/{id}', handler: [App\Controllers\LikeController::class, 'addLike']);
    $router->post(route: 'like/toggle', handler: [App\Controllers\LikeController::class, 'toggleLike']);
    $router->get(route: 'like', handler: [App\Controllers\LikeController::class, 'showLike']);
    $router->post(route: 'like/remove', handler: [App\Controllers\LikeController::class, 'removeLike']);

    // dơn hang
    $router->get(route: 'order', handler: [App\Controllers\OrderController::class, 'showOrders']);
    $router->get('order-detail/{id}', [App\Controllers\OrderController::class, 'orderDetail']);


    // admin
    $router->get('admin/orders', [App\Controllers\AdminOrderController::class, 'index']);
    $router->get('admin/revenue', [App\Controllers\AdminRevenueController::class, 'index']);


    // vouchers
    $router->get('admin/vouchers', [App\Controllers\VoucherController::class, 'index']);
    $router->post('admin/voucher/create', [App\Controllers\VoucherController::class, 'store']);
    $router->get('admin/voucher/delete/{id}', [App\Controllers\VoucherController::class, 'delete']);





    // khu vực cần quan tâm -----------

    # NB. You can cache the return value from $router->getData() so you don't have to create the routes each request - massive speed gains
    $dispatcher = new Phroute\Phroute\Dispatcher($router->getData());

    $response = $dispatcher->dispatch($_SERVER['REQUEST_METHOD'], $url);

    // Print out the value returned from the dispatched function
    echo $response;
} catch (Exception $e) {
    var_dump($e->getMessage());
    die;
}


?>