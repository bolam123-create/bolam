<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trang Chủ Bán Quần Áo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    .heart {
        font-size: 20px;
        cursor: pointer;
        transition: color 0.3s ease;
        color: #00BFFF;
        /* Màu xanh ban đầu */
    }

    .heart.liked {
        color: #e0245e;
        /* Màu đỏ khi đã ấn */
    }

    .fa-heart {
        transition: all 0.2s ease-in-out;
    }

    .fa-heart:hover {
        transform: scale(1.2);
    }
</style>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Shop Quần Áo</a>
            <a href="{{ route('like') }}" class="btn btn-outline-light">❤️ Danh Sách Yêu Thích</a>
            <a href="{{ route('cart') }}" class="btn btn-outline-light">🛒 Giỏ hàng</a>
            <a href="{{ route(url: 'order') }}" class="btn btn-outline-light">🧾 Đơn hàng của bạn</a>


            <a href="/like" class="btn btn-favorite" style="margin-left: 10px;">
                Yêu thích
                <?php if (!empty($_SESSION['like'])): ?>
                <span class="badge"><?= count($_SESSION['like']) ?></span>
                <?php endif; ?>
            </a>

        </div>
    </nav>
    @if(isset($_SESSION['success']) && isset($_GET['msg']))
        <div class="alert alert-success">
            {{ $_SESSION['success'] }}
        </div>
    @endif

    <div class="container">
        <div class="row">
            @foreach ($products as $product)
                <!-- Sản phẩm 1 -->
                <div class="col-md-4">
                    <div class="card mb-4">
                        <img src="{{ BASE_URL . $product->image }}" class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }} </h5>
                            <form action="{{ BASE_URL . 'like/toggle' }}" method="post" style="display:inline;">
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                @if(isset($_SESSION['like'][$product->id]))
                                    <button type="submit" class="btn btn-danger btn-sm">Đã yêu thích</button>
                                @else
                                    <button type="submit" class="btn btn-secondary btn-sm">Yêu thích</button>
                                @endif
                            </form>

                            <p class="card-text">{{ $product->price }}</p>
                            <form action="{{ route('add-to-cart/' . $product->id) }}" method="post">
                                <button type="submit" class="btn btn-success">Thêm vào giỏ hàng</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
<script>
    function timdo(element) {
        element.classList.toggle("liked");
        element.textContent = element.classList.contains("liked") ? "❤️" : "💙";
    }
</script>


</html>