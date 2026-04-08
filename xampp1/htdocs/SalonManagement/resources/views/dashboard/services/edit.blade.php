<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Chỉnh sửa dịch vụ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1>Chỉnh sửa dịch vụ</h1>

    <form action="{{ route('services.update', $service) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Tên dịch vụ</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $service->name) }}" required>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">Hạng mục</label>
            <select name="category" id="category" class="form-select" required>
                <option value="Tóc" {{ old('category', $service->category) == 'Tóc' ? 'selected' : '' }}>Tóc</option>
                <option value="Nail" {{ old('category', $service->category) == 'Nail' ? 'selected' : '' }}>Nail</option>
                <option value="Da" {{ old('category', $service->category) == 'Da' ? 'selected' : '' }}>Chăm sóc da</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Giá</label>
            <input type="number" name="price" id="price" class="form-control" step="0.01" value="{{ old('price', $service->price) }}" required>
        </div>
        <div class="mb-3">
            <label for="duration" class="form-label">Thời lượng (phút)</label>
            <input type="number" name="duration" id="duration" class="form-control" value="{{ old('duration', $service->duration) }}" required>
        </div>
        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="{{ route('services.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
