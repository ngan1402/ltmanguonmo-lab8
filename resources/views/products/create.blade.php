<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tạo sản phẩm</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2 class="mb-4 text-center text-primary">➕ Tạo sản phẩm mới</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.store') }}" method="POST" class="w-50 mx-auto">
    @csrf
    <div class="mb-3">
        <label>Tên sản phẩm</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Giá</label>
        <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Tồn kho</label>
        <input type="number" name="stock" value="{{ old('stock') }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Danh mục</label>
        <select name="category_id" class="form-control" required>
            <option value="">-- Chọn danh mục --</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ old('category_id')==$c->id ? 'selected' : '' }}>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-success">Tạo sản phẩm</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
</form>

</body>
</html>
