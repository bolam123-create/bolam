@extends('layout.main')
@section('content')
    <div class="container mt-4">
        <h1>Chào mừng bạn đến với bình nguyên vô vọng!</h1>



        <table class="table table-striped table-hover">
            <thead>
                <th>ID</th>
                <th>Name</th>
                <th>Image</th>
                <th>Price</th>
                <th>Desc</th>
                <th>Action</th>
            </thead>
            <tbody>
                @foreach ($products as $pro)
                    <tr>
                        <td>{{ $pro->id }}</td>
                        <td>{{ $pro->name }}</td>
                        <td>
                            @if(!empty($pro->image))
                                <img src="{{ BASE_URL . $pro->image }}" width="100" alt="">
                            @else
                                <span>Không có ảnh nhé</span>
                            @endif
                        </td>
                        <td>{{ $pro->price }}</td>
                        <td>{{ $pro->description }}</td>
                        <td>
                            <a href="{{ route('detail-product/' . $pro->id) }}" class="btn btn-warning btn-sm">Sửa</a>
                            <a href="{{ route('delete-product/' . $pro->id) }}" class="btn btn-danger btn-sm"
                                onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">Xóa</a>
                        </td>
                    </tr>
                @endforeach

            </tbody>

        </table>
    </div>
@endsection