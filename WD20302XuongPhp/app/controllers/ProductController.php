<?php
namespace App\Controllers;
use App\Models\Product;

class ProductController extends BaseController
{

    public $product;

    public function __construct()
    {
        $this->product = new Product();
    }

    public function index()
    {
        $products = $this->product->getProduct();

        return $this->render('product.list', compact('products'));
    }


    public function addProduct()
    {
        return $this->render('product.add');
    }



    public function postProduct()
    {
        // validate form
        if (isset($_POST['gui'])) {
            $errors = [];
        }
        // ktra trường rỗng
        if (empty($_POST['name'])) {
            $errors[] = "Bạn vui lòng nhập tên";
        }
        if (empty($_POST['price'])) {
            $errors[] = "Bạn vui lòng nhập giá";
        }
        if (empty($_POST['description'])) {
            $errors[] = "Bạn vui lòng nhập mô tả";
        }

        // ktra lỗi
        if (count($errors) >= 1) {
            flash('errors', $errors, 'add-product');
        } else {

            // Kiểm tra và upload ảnh
            $imagePath = null;
            if (!empty($_FILES['image']['name'])) {
                $imagePath = uploadFile($_FILES['image'], 'products');
            }
            // lưu sp vào database
            $check = $this->product->addProduct(null, $_POST['name'], $imagePath, $_POST['price'], $_POST['description']);
            if ($check) {
                flash('success', "Thêm thành công", 'list-product');
            }
        }

    }
    public function detail($id)
    {
        $products = $this->product->detailProduct($id);
        return $this->render('product.edit', compact('products'));
    }

    public function editProduct($id)
    {
        // validate form
        if (isset($_POST['gui'])) {
            $errors = [];
        }
        // ktra trường rỗng
        if (empty($_POST['name'])) {
            $errors[] = "Bạn vui lòng nhập tên";
        }
        if (empty($_POST['price'])) {
            $errors[] = "Bạn vui lòng nhập giá";
        }
        if (empty($_POST['description'])) {
            $errors[] = "Bạn vui lòng nhập mô tả";
        }

        // ktra lỗi
        if (count($errors) >= 1) {
            flash('errors', $errors, 'detail-product/' . $id);
        } else {
            // Lấy thông tin sản phẩm hiện tại
            $product = $this->product->detailProduct($id);
            $imagePath = $product->image; // Giữ nguyên ảnh cũ nếu không có ảnh mới

            // Kiểm tra nếu có ảnh mới thì upload và cập nhật đường dẫn ảnh
            if (!empty($_FILES['image']['name'])) {
                $newImage = uploadFile($_FILES['image'], 'products');

                if ($newImage) {
                    $imagePath = $newImage; // Chỉ cập nhật ảnh mới nếu upload thành công
                }
            }

            // Cập nhật sản phẩm trong database
            $check = $this->product->updateProduct($id, $_POST['name'], $imagePath, $_POST['price'], $_POST['description']);

            if ($check) {
                flash('success', "Sửa thành công", 'list-product');
            }
        }

    }

    public function delete($id)
    {
        // Gọi model để xóa sản phẩm
        $check = $this->product->deleteProduct($id);

        if ($check) {
            flash('success', 'Xóa sản phẩm thành công', 'list-product');
        } else {
            flash('error', 'Xóa sản phẩm thất bại', 'list-product');
        }
    }



}

?>