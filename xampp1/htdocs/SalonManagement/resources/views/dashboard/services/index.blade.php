@extends('layouts.app')

@section('title', 'Services - OG Salon')

@section('content')
<h1>Danh sách dịch vụ</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('services.create') }}" class="btn btn-primary mb-3">Thêm dịch vụ mới</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th><th>Hạng mục</th><th>Tên</th><th>Giá</th><th>Thời lượng (phút)</th><th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($services as $service)
        <tr>
            <td>{{ $service->id }}</td>
            <td>{{ $service->category }}</td>
            <td>{{ $service->name }}</td>
            <td>{{ number_format($service->price) }}đ</td>
            <td>{{ $service->duration }}</td>
            <td>
                <button class="btn btn-sm btn-warning edit-btn" data-id="{{ $service->id }}" data-name="{{ $service->name }}" data-category="{{ $service->category }}" data-price="{{ $service->price }}" data-duration="{{ $service->duration }}">Sửa</button>
                <form action="{{ route('services.destroy', $service) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Xóa dịch vụ này?')">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="modal fade" id="editServiceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Chỉnh sửa dịch vụ</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editServiceForm" method="POST">
        @csrf @method('PUT')
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Tên dịch vụ</label>
            <input type="text" name="name" id="edit-name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Hạng mục</label>
            <select name="category" id="edit-category" class="form-select" required>
                <option value="">Chọn hạng mục</option>
                <option value="Tóc">Tóc</option>
                <option value="Nail">Nail</option>
                <option value="Da">Chăm sóc da</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Giá</label>
            <input type="number" name="price" id="edit-price" class="form-control" step="0.01" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Thời lượng (phút)</label>
            <input type="number" name="duration" id="edit-duration" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" id="deleteServiceBtn">Xóa</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
          <button type="submit" class="btn btn-primary">Cập nhật</button>
        </div>
      </form>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.edit-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = btn.getAttribute('data-id');
            document.getElementById('edit-name').value = btn.getAttribute('data-name');
            document.getElementById('edit-category').value = btn.getAttribute('data-category');
            document.getElementById('edit-price').value = btn.getAttribute('data-price');
            document.getElementById('edit-duration').value = btn.getAttribute('data-duration');
            var form = document.getElementById('editServiceForm');
            form.action = '/services/' + id;
            document.getElementById('deleteServiceBtn').onclick = function() {
                if(confirm('Bạn có chắc muốn xóa dịch vụ này?')) {
                    var delForm = document.createElement('form');
                    delForm.method = 'POST';
                    delForm.action = '/services/' + id;
                    delForm.innerHTML = '@csrf @method("DELETE")';
                    document.body.appendChild(delForm);
                    delForm.submit();
                }
            };
            new bootstrap.Modal(document.getElementById('editServiceModal')).show();
        });
    });
});
</script>
@endpush
@endsection
