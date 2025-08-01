@extends('layout.main')
@section('content')
    <h2>🎁 Quản lý Voucher</h2>

    <!-- Form thêm -->
    <form action="{{ route('admin/voucher/create') }}" method="post" style="margin-bottom: 20px;">
        <input type="text" name="code" placeholder="Nhập mã voucher" required>
        <input type="number" name="discount" placeholder="% giảm" required min="1" max="100">
        <button type="submit">Thêm Voucher</button>
    </form>

    <table border="1" cellpadding="10" cellspacing="0" width="60%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Mã Voucher</th>
                <th>Giảm (%)</th>
                <th>Ngày tạo</th>
                <th>Xoá</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($vouchers as $v): ?>
            <tr>
                <td><?= $v->id ?></td>
                <td><?= $v->code ?></td>
                <td><?= $v->discount ?>%</td>
                <td><?= $v->created_at ?></td>
                <td><a href="{{ route('admin/voucher/delete/' . $v->id) }}" class="btn btn-danger btn-sm"
                    onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')">Xóa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
@endsection