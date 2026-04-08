<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Thêm dịch vụ</title>
    @vite('resources/css/app.css')
</head>
<body>
<div class="container">
    <h1>Thêm dịch vụ mới</h1>

    <form action="{{ route('services.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Tên dịch vụ</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Giá</label>
            <input type="number" name="price" id="price" class="form-control" step="0.01" required>
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Thời lượng (phút)</label>
            <input type="number" name="duration" id="duration" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Lưu</button>
        <a href="{{ route('services.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
@vite('resources/js/app.js')
</body>
</html>
