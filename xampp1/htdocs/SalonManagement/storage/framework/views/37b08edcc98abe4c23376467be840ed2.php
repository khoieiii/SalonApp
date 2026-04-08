<?php $__env->startSection('title', 'Giỏ hàng - OG Salon'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h3 class="fw-bold mb-4" style="color:var(--salon)"><i class="bi bi-cart3 me-2"></i>Giỏ hàng</h3>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show"><?php echo e(session('success')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?php echo e(session('error')); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <?php if($items->isEmpty()): ?>
        <div class="text-center py-5 card border-0 shadow-sm">
            <i class="bi bi-cart-x display-4 text-muted opacity-50"></i>
            <p class="text-muted mt-3">Giỏ hàng trống.</p>
            <a href="<?php echo e(route('store.products')); ?>" class="btn btn-salon rounded-pill">Xem sản phẩm</a>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Sản phẩm</th>
                            <th class="text-center" style="width:140px">Đơn giá</th>
                            <th class="text-center" style="width:160px">Số lượng</th>
                            <th class="text-end" style="width:120px">Thành tiền</th>
                            <th style="width:60px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $p = $row->product;
                                $line = $p ? (float) $p->price * (int) $row->quantity : 0;
                            ?>
                            <?php if(!$p): ?>
                                <?php continue; ?>
                            <?php endif; ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if($p->primaryImage): ?>
                                            <img src="<?php echo e(asset('storage/'.$p->primaryImage->image_path)); ?>" alt="" class="rounded" style="width:56px;height:56px;object-fit:cover;">
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-semibold"><?php echo e($p->name); ?></div>
                                            <div class="small text-muted">Còn <?php echo e($p->stock_quantity); ?> trong kho</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center"><?php echo e(number_format($p->price, 0, ',', '.')); ?>đ</td>
                                <td>
                                    <form method="POST" action="<?php echo e(route('customer.cart.update', $row)); ?>" class="d-flex justify-content-center align-items-center gap-1">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <input type="number" name="quantity" value="<?php echo e($row->quantity); ?>" min="1" max="<?php echo e($p->stock_quantity); ?>" class="form-control form-control-sm text-center" style="width:70px">
                                        <button type="submit" class="btn btn-sm btn-outline-salon">Cập nhật</button>
                                    </form>
                                </td>
                                <td class="text-end fw-semibold" style="color:var(--salon)"><?php echo e(number_format($line, 0, ',', '.')); ?>đ</td>
                                <td>
                                    <form method="POST" action="<?php echo e(route('customer.cart.remove', $row)); ?>" onsubmit="return confirm('Xóa sản phẩm này?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-3 py-3">
                <div>
                    <span class="text-muted">Tạm tính:</span>
                    <span class="fs-4 fw-bold ms-2" style="color:var(--salon)"><?php echo e(number_format($subtotal, 0, ',', '.')); ?>đ</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?php echo e(route('store.products')); ?>" class="btn btn-outline-secondary rounded-pill">Tiếp tục mua</a>
                    <form method="POST" action="<?php echo e(route('customer.cart.checkout')); ?>" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-salon rounded-pill px-4">
                            <i class="bi bi-credit-card me-1"></i> Thanh toán
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.client', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/store/cart/index.blade.php ENDPATH**/ ?>