<?php
namespace App\Controllers;
use App\Models\Product;
use App\Models\Order;

class CartController extends BaseController
{
    public $product;
    public $order;

    public function __construct()
    {
        $this->product = new Product();
        $this->order = new Order();
    }
    public function add($id)
    {

        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = []; // tạo mảng giỏ hàng rỗng
        }

        // Lấy thông tin sản phẩm từ model
        $product = $this->product->detailProduct($id);

        if (!$product) {
            $_SESSION['error'] = "Sản phẩm không tồn tại!";
            header("Location: " . BASE_URL . "home");
            exit;
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => 1
            ];
        }

        $_SESSION['successLike'] = "Đã thêm sản phẩm vào giỏ hàng!";
        header("Location: " . BASE_URL . "cart");
        exit;
    }

    public function checkout()
    {

        if (empty($_SESSION['cart'])) {
            $_SESSION['error'] = "Giỏ hàng rỗng. Không thể đặt hàng!";
            header("Location: " . route('cart'));
            exit;
        }

        $orderModel = new Order(); // Đảm bảo đã use đúng class
        $cart = $_SESSION['cart'];
        $order_date = date('Y-m-d H:i:s');
        $address = 'Chưa cung cấp'; // Có thể cập nhật từ form
        $voucher = ''; // Có thể cập nhật từ form

        foreach ($cart as $productId => $item) {
            $orderModel->create(
                $productId,
                $item['quantity'],
                $order_date,
                $address,
                $voucher
            );
        }

        unset($_SESSION['cart']);
        $_SESSION['success'] = "Đặt hàng thành công!";
        header("Location: " . route('cart'));
        exit;
    }





    public function showCart()
    {
        $cartItems = $_SESSION['cart'] ?? [];
        return $this->render('client.list-cart', compact('cartItems'));
    }
}

?>