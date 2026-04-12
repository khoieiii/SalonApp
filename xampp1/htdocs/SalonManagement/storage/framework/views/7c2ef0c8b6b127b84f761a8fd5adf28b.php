<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salon Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root { --salon: #630478; }
        body { scroll-behavior: smooth; }
        .navbar-brand { color: var(--salon) !important; font-size: 1.3rem; }
        .nav-link:hover { color: var(--salon) !important; }
        .btn-salon { background: var(--salon); color: #fff; }
        .btn-salon:hover { background: #4a0359; color: #fff; }
        .btn-outline-salon { border-color: var(--salon); color: var(--salon); }
        .btn-outline-salon:hover { background: var(--salon); color: #fff; }
        .hero { background: linear-gradient(135deg, #f8f5ff 60%, #ede0f8 100%); }
        .hero-slider .carousel-inner { border-radius: 24px; }
        .hero-slider .carousel-item { transition: transform .9s ease-in-out; }
        .hero-slider .carousel-item-next:not(.carousel-item-start),
        .hero-slider .active.carousel-item-end { transform: translateX(100%); }
        .hero-slider .carousel-item-prev:not(.carousel-item-end),
        .hero-slider .active.carousel-item-start { transform: translateX(-100%); }
        .hero-slider .carousel-item img { width: 100%; height: 380px; object-fit: cover; border-radius: 24px; box-shadow: 0 1rem 3rem rgba(0,0,0,.12); }
        .hero-slide-placeholder { display: none; height: 380px; background: rgba(255,255,255,.92); border: 2px dashed #d4a0e0; border-radius: 24px; box-shadow: 0 1rem 3rem rgba(0,0,0,.08); }
        .hero-slider .carousel-indicators [data-bs-target] { background-color: var(--salon); transition: transform .3s ease, opacity .3s ease; }
        .hero-slider .carousel-indicators .active { transform: scale(1.15); }
        .service-card { transition: transform .2s, box-shadow .2s; cursor: pointer; }
        .service-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(99,4,120,.12); }
        .service-image { width: 100%; height: 160px; object-fit: cover; border-radius: 12px; }
        .service-image-placeholder { display: none; height: 160px; background: #f4ecfa; border: 2px dashed #d4a0e0; border-radius: 12px; }
        .store-toast-wrap { position: fixed; top: 20px; right: 20px; z-index: 1080; }
        .store-toast { min-width: 260px; border: 0; border-radius: 14px; box-shadow: 0 10px 30px rgba(99,4,120,.18); background: var(--salon); color: #fff; }
        .store-toast .toast-body { padding: .9rem 1rem; }
        .modal-header { background: var(--salon); color: white; border-radius: 12px 12px 0 0; }
        .modal-header .btn-close { filter: invert(1); }
        section { scroll-margin-top: 70px; }
    </style>
</head>
<body>

<?php if(session('success')): ?>
    <div class="store-toast-wrap">
        <div id="storeSuccessToast" class="toast store-toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
            <div class="toast-body">
                <?php echo e(session('success')); ?>

            </div>
        </div>
    </div>
<?php endif; ?>

<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo e(route('store.home')); ?>">
            <i class="bi bi-scissors me-1" style="color:var(--salon)"></i>Salon Store
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-expanded="false">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo e(route('store.products')); ?>">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                <?php if(auth()->guard('customer')->check()): ?>
                    <a href="<?php echo e(route('customer.profile')); ?>" class="btn btn-sm btn-outline-salon rounded-pill">
                        <i class="bi bi-person-circle me-1"></i><?php echo e(Auth::guard('customer')->user()->name); ?>

                    </a>
                    <form method="POST" action="<?php echo e(route('customer.logout')); ?>" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-sm btn-outline-secondary rounded-pill">
                            <i class="bi bi-box-arrow-right me-1"></i>Đăng xuất
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login', ['source' => 'customer'])); ?>" class="btn btn-sm btn-outline-salon rounded-pill">Đăng nhập</a>
                    <a href="<?php echo e(route('customer.register')); ?>" class="btn btn-sm btn-salon rounded-pill">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<section id="home" class="hero py-5">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h1 class="display-5 fw-bold mb-3">Chào mừng đến<br><span style="color:var(--salon)">OG Salon Store</span></h1>
                <p class="lead text-muted mb-4">Nơi chăm sóc tóc và làm đẹp với đội ngũ chuyên nghiệp, dịch vụ tận tâm.</p>
                <a href="#services" class="btn btn-salon btn-lg rounded-pill px-4 me-2">Xem dịch vụ</a>
                <a href="<?php echo e(route('store.products')); ?>" class="btn btn-outline-salon btn-lg rounded-pill px-4 me-2">
                    <i class="bi bi-bag-heart me-1"></i>Sản phẩm
                </a>
                <button class="btn btn-outline-secondary btn-lg rounded-pill px-4" data-book-trigger>
                    <i class="bi bi-calendar-check me-1"></i>Đặt lịch ngay
                </button>
            </div>
            <div class="col-lg-6 text-center">
                <div id="heroSalonCarousel" class="carousel slide hero-slider" data-bs-ride="carousel" data-bs-interval="3000" data-bs-pause="false">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#heroSalonCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#heroSalonCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#heroSalonCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="/images/images/sanhsalon-1.jpg" alt="OG Salon 1" loading="eager">
                        </div>
                        <div class="carousel-item">
                            <img src="/images/images/sanhsalon-3.jpg" alt="OG Salon 2" loading="lazy">
                        </div>
                        <div class="carousel-item">
                            <img src="/images/images/sanhsalon-4.jpg" alt="OG Salon 3" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="about" class="py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3">About Us</h2>
                <p class="text-muted">Salon Store mang đến trải nghiệm làm đẹp hiện đại, sạch sẽ và thân thiện cho mọi khách hàng.</p>
                <ul class="list-unstyled text-muted">
                    <li class="mb-1"><i class="bi bi-check-circle-fill me-2" style="color:var(--salon)"></i>Đội ngũ thợ chuyên nghiệp</li>
                    <li class="mb-1"><i class="bi bi-check-circle-fill me-2" style="color:var(--salon)"></i>Sản phẩm cao cấp</li>
                    <li><i class="bi bi-check-circle-fill me-2" style="color:var(--salon)"></i>Không gian sạch sẽ</li>
                </ul>
            </div>
            <div class="col-lg-6 d-flex gap-3 flex-wrap justify-content-center">
                <div class="text-center p-3 rounded-3" style="background:#f8f5ff;width:130px">
                    <div class="fw-bold fs-2" style="color:var(--salon)">5+</div>
                    <div class="small text-muted">Năm kinh nghiệm</div>
                </div>
                <div class="text-center p-3 rounded-3" style="background:#f8f5ff;width:130px">
                    <div class="fw-bold fs-2" style="color:var(--salon)">1k+</div>
                    <div class="small text-muted">Khách hài lòng</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
    $featuredProducts = \App\Models\Product::with('primaryImage')->where('is_active', true)->inRandomOrder()->take(4)->get();
?>

<?php if($featuredProducts->count() > 0): ?>
<section class="py-5" style="background:#fff">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0"><i class="bi bi-bag-heart me-2" style="color:var(--salon)"></i>Sản phẩm nổi bật</h3>
            <a href="<?php echo e(route('store.products')); ?>" class="btn btn-sm btn-outline-salon rounded-pill">
                Xem tất cả <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-3">
            <?php $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $fimg = $fp->primaryImage; ?>
            <div class="col-6 col-md-3">
                <a href="<?php echo e(route('store.products')); ?>?category=<?php echo e($fp->category); ?>" class="text-decoration-none">
                    <div class="card border-0 h-100 rounded-3 overflow-hidden" style="box-shadow:0 2px 12px rgba(99,4,120,.08);transition:transform .2s,box-shadow .2s">
                        <div style="height:140px;overflow:hidden;background:#f8f5ff">
                            <?php if($fimg): ?>
                                <img src="<?php echo e(asset('storage/'.$fimg->image_path)); ?>" alt="<?php echo e($fp->name); ?>"
                                     class="w-100 h-100" style="object-fit:cover"
                                     onerror="this.style.display='none'">
                            <?php else: ?>
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-image text-secondary fs-2"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-body p-3 text-center">
                            <div class="small text-muted mb-1" style="font-size:.7rem"><?php echo e(ucfirst($fp->category)); ?></div>
                            <div class="fw-semibold text-dark" style="font-size:.82rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;"><?php echo e($fp->name); ?></div>
                            <div class="fw-bold mt-1" style="color:var(--salon);font-size:.88rem"><?php echo e(number_format($fp->price,0,',','.')); ?>đ</div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section id="services" class="py-5" style="background:#f8f5ff">
    <div class="container">
        <h2 class="fw-bold mb-2 text-center">Dịch vụ của chúng tôi</h2>
        <p class="text-muted text-center mb-4">Chọn dịch vụ phù hợp và đặt lịch ngay hôm nay</p>
        <div class="row g-3">
            <?php
                $services = [
                    ['icon' => 'bi-scissors', 'name' => 'Cắt tóc tạo kiểu', 'desc' => 'Cắt tỉa, tạo kiểu theo xu hướng mới nhất.', 'img' => '/images/images/cat-toc.jpg'],
                    ['icon' => 'bi-palette', 'name' => 'Nhuộm tóc thời trang', 'desc' => 'Nhuộm màu, ombre, highlight đa dạng.', 'img' => '/images/images/nhuom-toc.jpg'],
                    ['icon' => 'bi-droplet-half', 'name' => 'Gội đầu dưỡng sinh', 'desc' => 'Gội đầu thư giãn kết hợp dưỡng tóc.', 'img' => '/images/images/goi-dau.jpg'],
                    ['icon' => 'bi-stars', 'name' => 'Nails', 'desc' => 'Manicure và Pedicure nghệ thuật.', 'img' => '/images/images/nails.jpg'],
                ];
            ?>
            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4">
                <div class="card border-0 bg-white h-100 service-card rounded-3 overflow-hidden">
                    <img src="<?php echo e($svc['img']); ?>" alt="<?php echo e($svc['name']); ?>" class="service-image" loading="lazy"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div style="height:160px; background:#f8f5ff; border-radius:12px; display:none; align-items:center; justify-content:center;" class="service-image-placeholder">
                        <i class="<?php echo e($svc['icon']); ?> fs-1" style="color:#d4a0e0"></i>
                    </div>
                    <div class="card-body p-4 text-center">
                        <h6 class="fw-bold mb-1"><?php echo e($svc['name']); ?></h6>
                        <p class="text-muted small mb-3"><?php echo e($svc['desc']); ?></p>
                        <button class="btn btn-sm btn-outline-salon rounded-pill" data-book-trigger>Đặt lịch</button>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<section id="contact" class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3">Liên hệ với chúng tôi</h2>
                <ul class="list-unstyled text-muted">
                    <li class="mb-2"><i class="bi bi-telephone-fill me-2" style="color:var(--salon)"></i>Hotline: <strong>0703590420</strong></li>
                    <li class="mb-2"><i class="bi bi-envelope-fill me-2" style="color:var(--salon)"></i>Email: <strong>support@salon.com</strong></li>
                    <li class="mb-2"><i class="bi bi-geo-alt-fill me-2" style="color:var(--salon)"></i>Địa chỉ: <strong>88 Pasteur, Ho Chi Minh City</strong></li>
                    <li><i class="bi bi-clock-fill me-2" style="color:var(--salon)"></i>Giờ mở cửa: <strong>9:00 – 18:00 hàng ngày</strong></li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="p-4 rounded-3 bg-white shadow-sm">
                    <h6 class="fw-bold mb-3">Gửi tin nhắn</h6>
                    <div class="mb-2"><input type="text" class="form-control" placeholder="Họ tên của bạn"></div>
                    <div class="mb-2"><input type="email" class="form-control" placeholder="Email"></div>
                    <div class="mb-2"><textarea class="form-control" rows="3" placeholder="Nội dung..."></textarea></div>
                    <button class="btn btn-salon w-100 rounded-pill">Gửi</button>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="py-3 text-center text-muted small border-top">© <?php echo e(date('Y')); ?> OG Salon Store. All rights reserved.</footer>

<?php if(auth()->guard('customer')->guest()): ?>
<div class="modal fade" id="bookingGateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-calendar-check me-2"></i>Đặt lịch hẹn</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="text-muted mb-4">Vui lòng chọn một trong các tùy chọn bên dưới để tiếp tục đặt lịch.</p>
                <div class="d-grid gap-3">
                    <a href="<?php echo e(route('login', ['source' => 'customer', 'redirect' => route('store.book')])); ?>" class="btn btn-salon btn-lg rounded-pill">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập
                    </a>
                    <a href="<?php echo e(route('customer.register', ['redirect' => route('store.book')])); ?>" class="btn btn-outline-salon btn-lg rounded-pill">
                        <i class="bi bi-person-plus me-2"></i>Đăng ký tài khoản mới
                    </a>
                    <hr class="my-1">
                    <a href="<?php echo e(route('store.book')); ?>?guest=1" class="btn btn-outline-secondary btn-lg rounded-pill">
                        <i class="bi bi-person me-2"></i>Tiếp tục với tư cách khách
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const storeSuccessToast = document.getElementById('storeSuccessToast');
    if (storeSuccessToast) bootstrap.Toast.getOrCreateInstance(storeSuccessToast).show();

    document.querySelectorAll('[data-book-trigger]').forEach(btn => {
        btn.addEventListener('click', () => {
            <?php if(auth()->guard('customer')->check()): ?>
                window.location.href = '<?php echo e(route("store.book")); ?>';
            <?php else: ?>
                new bootstrap.Modal(document.getElementById('bookingGateModal')).show();
            <?php endif; ?>
        });
    });
</script>

<a href="tel:0703590420" class="fab-phone" title="Gọi ngay: 0703 590 420">
    <i class="bi bi-telephone-fill"></i>
</a>

<style>
    .fab-phone {
        position: fixed;
        bottom: 28px;
        right: 28px;
        z-index: 1050;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        background: var(--salon);
        color: #fff;
        border-radius: 50%;
        text-decoration: none;
        box-shadow: 0 4px 20px rgba(99,4,120,.35);
        font-size: 1.25rem;
    }
    .fab-phone:hover { background: #4a0359; color: #fff; }
</style>

</body>
</html>
<?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/store/home.blade.php ENDPATH**/ ?>