<?php
namespace App\Controllers;

use App\Models\Product;

class LikeController extends BaseController
{
    protected $product;

    public function __construct()
    {
        $this->product = new Product();
    }

    // POST /like/toggle
    public function toggleLike()
    {
        $id = $_POST['product_id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = "Thiếu ID sản phẩm.";
            header("Location: " . BASE_URL . "home");
            exit;
        }

        if (!isset($_SESSION['like'])) {
            $_SESSION['like'] = []; // đảm bảo mảng dạng id => sản phẩm
        }

        // Nếu đã tồn tại, xoá đi
        if (isset($_SESSION['like'][$id])) {
            unset($_SESSION['like'][$id]);
            $_SESSION['success'] = "Đã xoá khỏi danh sách yêu thích.";
        } else {
            // Nếu chưa có thì thêm vào
            $product = $this->product->detailProduct($id);
            if ($product) {
                // DÙ CHỌN LẠI CŨNG KHÔNG TẠO DÒNG MỚI
                $_SESSION['like'][$id] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image
                ];
                $_SESSION['success'] = "Đã thêm vào danh sách yêu thích.";
            } else {
                $_SESSION['error'] = "Sản phẩm không tồn tại.";
            }
        }

        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit;
    }


    // GET /like
    public function showLike()
    {
        $likes = $_SESSION['like'] ?? [];
        $this->render('client.like', compact('likes'));
    }

    // POST /like/remove
    public function removeLike()
    {
        $id = $_POST['product_id'] ?? null;

        if ($id !== null && isset($_SESSION['like'][$id])) {
            unset($_SESSION['like'][$id]); // XÓA CHÍNH XÁC PHẦN TỬ
            $_SESSION['success'] = "Đã xoá sản phẩm yêu thích.";
        } else {
            $_SESSION['error'] = "Không tìm thấy sản phẩm để xoá.";
        }

        header("Location: " . BASE_URL . "like");
        exit;
    }

}
