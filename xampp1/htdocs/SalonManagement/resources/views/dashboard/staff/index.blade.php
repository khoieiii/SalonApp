@extends('layouts.app')

@section('title', 'Employees - OG Salon')

@section('content')
<h1>Danh sách nhân viên</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="d-flex gap-2 mb-3">
    <a href="{{ route('staff.create') }}" class="btn btn-primary">Thêm nhân viên mới</a>
    <a href="{{ route('staff.work-schedule') }}" class="btn btn-outline-primary">
        <i class="bi bi-calendar-week"></i> Lịch làm việc
    </a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th><th>Tên</th><th>Email</th><th>SĐT</th><th>Chuyên môn</th><th>Vai trò</th><th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($staff as $member)
        <tr>
            <td>{{ $member->id }}</td>
            <td>{{ $member->name }}</td>
            <td>{{ $member->email }}</td>
            <td>{{ $member->phone }}</td>
            <td>{{ $member->specialty ?? 'N/A' }}</td>
            <td><span class="badge bg-{{ $member->role == 'admin' ? 'danger' : ($member->role == 'general' ? 'warning' : 'secondary') }}">{{ ucfirst($member->role) }}</span></td>
            <td>
                <a href="{{ route('staff.edit', $member) }}" class="btn btn-sm btn-warning">Sửa</a>
                <form action="{{ route('staff.destroy', $member) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Xóa nhân viên này?')">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@push('scripts')
<script>
    setTimeout(function() {
        document.querySelectorAll('.alert-success').forEach(function(el) {
            el.style.transition = 'opacity 0.5s ease-out';
            el.style.opacity = '0';
            setTimeout(function(){ el.remove(); }, 500);
        });
    }, 5000);
</script>
@endpush
@endsection
