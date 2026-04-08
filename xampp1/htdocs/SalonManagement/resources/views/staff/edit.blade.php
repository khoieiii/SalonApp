<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Chỉnh sửa nhân viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h1>Chỉnh sửa nhân viên</h1>
    <form action="{{ route('staff.update', $staff) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Tên nhân viên</label>
            <input type="text" name="name" value="{{ old('name', $staff->name) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email', $staff->email) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" value="{{ old('phone', $staff->phone) }}" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Chuyên môn</label>
            <select name="specialty" class="form-select">
                <option value="hair" {{ old('specialty', $staff->specialty)=='hair'?'selected':'' }}>Hair</option>
                <option value="face" {{ old('specialty', $staff->specialty)=='face'?'selected':'' }}>Face</option>
                <option value="nail" {{ old('specialty', $staff->specialty)=='nail'?'selected':'' }}>Nail</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Vai trò</label>
            <select name="role" class="form-select" required>
                <option value="admin" {{ old('role', $staff->role)=='admin'?'selected':'' }}>Admin</option>
                <option value="general" {{ old('role', $staff->role)=='general'?'selected':'' }}>General</option>
                <option value="employee" {{ old('role', $staff->role)=='employee'?'selected':'' }}>Employee</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="active" class="form-select" required>
                <option value="1" {{ old('active', $staff->active)=='1'?'selected':'' }}>Active</option>
                <option value="0" {{ old('active', $staff->active)=='0'?'selected':'' }}>Inactive</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Mật khẩu mới (để trống nếu không đổi)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="{{ route('staff.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
