<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Danh sách dịch vụ</title>
    @vite('resources/css/app.css')
</head>
<body>
<div class="container">
    <h1>Danh sách dịch vụ</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('services.create') }}" class="btn btn-primary mb-3">Thêm dịch vụ mới</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Tên</th>
                <th>Giá</th>
                <th>Thời lượng (phút)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $service)
                <tr>
                    <td>{{ $service->id }}</td>
                    <td>{{ $service->name }}</td>
                    <td>{{ number_format($service->price) }}đ</td>
                    <td>{{ $service->duration }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@vite('resources/js/app.js')
</body>
</html>
