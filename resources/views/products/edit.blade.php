<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2 class="mb-4 text-center text-primary">✏️ Sửa sản phẩm</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.update', $product) }}" method="POST" class="w-50 mx-auto">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Tên sản phẩm</label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Giá</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Tồn kho</label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Danh mục</label>
        <select name="category_id" class="form-control" required>
            <option value="">-- Chọn danh mục --</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ old('category_id', $product->category_id)==$c->id ? 'selected' : '' }}>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-warning">Cập nhật sản phẩm</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Quay lại</a>
</form>

</body>
</html>
