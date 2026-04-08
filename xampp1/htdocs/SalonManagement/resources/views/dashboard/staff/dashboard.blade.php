<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Bảng điều khiển nhân viên - OG Salon Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Xx9L..." crossorigin="anonymous">
    <style>
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
        }
        .dashboard-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logout-btn {
            background-color: white;
            color: #667eea;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: 600;
        }
        .logout-btn:hover {
            background-color: #f0f0f0;
        }
        .staff-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #c71585;
        }
        .staff-info h5 {
            color: #c71585;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="dashboard-header">
    <div class="container">
        <div class="dashboard-title">
            <div>
                <h1>OG Salon Store - Nhân viên</h1>
                <p class="mb-0">Chào mừng, {{ Auth::guard('staff')->user()->name }}</p>
            </div>
            <form action="{{ route('staff.logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">Đăng xuất</button>
            </form>
        </div>
    </div>
</div>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="staff-info">
        <h5>Thông tin cá nhân</h5>
        <p><strong>Tên:</strong> {{ Auth::guard('staff')->user()->name }}</p>
        <p><strong>Email:</strong> {{ Auth::guard('staff')->user()->email }}</p>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Lịch hẹn</h5>
                    <p class="card-text" style="font-size: 2.5rem; color: #c71585;">0</p>
                    <p class="text-muted">Hôm nay</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Doanh thu</h5>
                    <p class="card-text" style="font-size: 2.5rem; color: #667eea;">0đ</p>
                    <p class="text-muted">Hôm nay</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Đánh giá</h5>
                    <p class="card-text" style="font-size: 2.5rem; color: #ffc107;">5.0 ⭐</p>
                    <p class="text-muted">Từ khách hàng</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
    // auto-dismiss success alerts
    setTimeout(function() {
        document.querySelectorAll('.alert-success').forEach(function(el) {
            el.classList.add('fade');
            el.classList.add('show');
            el.style.transition = 'opacity 0.5s ease-out';
            el.style.opacity = '0';
            setTimeout(function(){ el.remove(); }, 500);
        });
    }, 5000);
</script>
</body>
</html>
