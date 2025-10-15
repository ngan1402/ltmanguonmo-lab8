<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

    <h2 class="mb-4 text-center text-primary">🎓 Danh sách sinh viên và các môn học đã đăng ký</h2>

    <!-- Form tìm kiếm -->
    <form class="row mb-3" method="GET" action="{{ route('students.index') }}">
        <div class="col-md-4">
            <input type="text" name="keyword" value="{{ $keyword ?? '' }}" class="form-control" placeholder="Tìm sinh viên...">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Tìm kiếm</button>
        </div>
    </form>

    <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>STT</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Môn học</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <!-- STT theo trang -->
                    <td>{{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>
                        @forelse($student->courses as $course)
                            <span class="badge bg-info text-dark">{{ $course->title }}</span>
                        @empty
                            <span class="text-muted">Chưa đăng ký môn học</span>
                        @endforelse
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-muted">Không có sinh viên nào.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Phân trang -->
    <div class="d-flex justify-content-center">
        {{ $students->links('pagination::bootstrap-5') }}
    </div>

</body>
</html>
