<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sản phẩm > 100.000</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2 class="text-center mb-4 text-primary">📦 Sản phẩm có giá > 100.000</h2>

<table class="table table-bordered text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Danh mục</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ number_format($p->price, 0, ',', '.') }} đ</td>
            <td>{{ $p->category?->name ?? 'Không có danh mục' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4">Không có sản phẩm nào</td>
        </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
