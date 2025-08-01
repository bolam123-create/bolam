@extends('layout.main')
@section('content')
    <div class="container mt-4">
        <h2>Thêm mới sản phẩm</h2>
        @if(isset($_SESSION['errors']) && isset($_GET['msg']))
        <div class="alert alert-danger">
            <ul>
                @foreach ($_SESSION['errors'] as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(isset($_SESSION['success']) && isset($_GET['msg']))
            <div class="alert alert-success">
                {{ $_SESSION['success'] }}
            </div>
        @endif
        <form action="{{ route('post-product') }}" method="post" enctype="multipart/form-data">
            <div class="form-group mb-3">
                <label for="">Ten SP</label>
                <input type="text" name="name" class="form-control" placeholder="Nhập tên sp">
            </div>
            <div class="form-group mb-3">
                <label for="">Image</label>
                <input type="file" name="image" class="form-control" placeholder="Nhập ảnh sp">
            </div>
            <div class="form-group mb-3">
                <label for="">Giá</label>
                <input type="text" name="price" class="form-control" placeholder="Nhập price">
            </div>
            <div class="form-group mb-3">
                <label for="">MO ta</label>
                <input type="text" name="description" class="form-control" placeholder="Nhập tên description">
            </div>
            <button type="submit" name="gui" class="btn btn-primary">Gửi</button>
        </form>
    </div>

@endsection