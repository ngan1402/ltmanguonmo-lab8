<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách người dùng</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

    <h2 class="mb-4 text-center text-primary">👥 Danh sách người dùng và thông tin Profile</h2>

    <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Email</th>
                <th>Địa chỉ</th>
                <th>Điện thoại</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->profile->address ?? '-' }}</td>
                    <td>{{ $user->profile->phone ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-muted">Không có người dùng nào.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>