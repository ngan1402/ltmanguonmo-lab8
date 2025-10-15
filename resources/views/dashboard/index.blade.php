<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Bài 08</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h1 class="text-center mb-5 text-primary">📊 Dashboard Bài 08</h1>

<!-- 1️⃣ Sản phẩm > 100.000 -->
<h3 class="text-success mb-3">📦 Sản phẩm có giá > 100.000</h3>
<table class="table table-bordered table-striped text-center align-middle mb-5">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Danh mục</th>
        </tr>
    </thead>
    <tbody>
        @forelse($productsAbove100k as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ number_format($p->price,0,',','.') }} đ</td>
            <td>{{ $p->category?->name ?? 'Không có danh mục' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4">Không có sản phẩm nào</td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- 2️⃣ Đếm sản phẩm theo danh mục -->
<h3 class="text-success mb-3">📂 Số lượng sản phẩm theo danh mục</h3>
<table class="table table-bordered table-striped text-center align-middle mb-5">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Tên danh mục</th>
            <th>Số sản phẩm</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $c)
        <tr>
            <td>{{ $c->id }}</td>
            <td>{{ $c->name }}</td>
            <td>{{ $c->products_count }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- 3️⃣ Sinh viên kèm số môn học -->
<h3 class="text-success mb-3">👨‍🎓 Sinh viên và số lượng môn học đăng ký</h3>
<table class="table table-bordered table-striped text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Họ tên</th>
            <th>Email</th>
            <th>Số môn học</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $s)
        <tr>
            <td>{{ $s->id }}</td>
            <td>{{ $s->name }}</td>
            <td>{{ $s->email }}</td>
            <td>{{ $s->courses_count }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
