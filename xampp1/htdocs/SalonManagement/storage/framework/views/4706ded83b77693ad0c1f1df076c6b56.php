<?php $__env->startSection('title', 'Quản lý sản phẩm - OG Salon'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0"><i class="bi bi-bag me-2"></i>Quản lý sản phẩm</h2>
    <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Thêm sản phẩm
    </a>
</div>


<div class="row g-3 mb-4">
    <div class="col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                    <i class="bi bi-box-seam text-primary fs-5"></i>
                </div>
                <div>
                    <div class="small text-muted">Tổng sản phẩm</div>
                    <div class="fw-bold fs-4"><?php echo e($stats['total']); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                    <i class="bi bi-exclamation-triangle text-warning fs-5"></i>
                </div>
                <div>
                    <div class="small text-muted">Sắp hết hàng</div>
                    <div class="fw-bold fs-4"><?php echo e($stats['lowStock']); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-danger bg-opacity-10 d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                    <i class="bi bi-x-circle text-danger fs-5"></i>
                </div>
                <div>
                    <div class="small text-muted">Hết hàng</div>
                    <div class="fw-bold fs-4"><?php echo e($stats['outOfStock']); ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center" style="width:48px;height:48px;">
                    <i class="bi bi-currency-dollar text-success fs-5"></i>
                </div>
                <div>
                    <div class="small text-muted">Giá trị kho</div>
                    <div class="fw-bold fs-5"><?php echo e(number_format($stats['totalValue'], 0, ',', '.')); ?>đ</div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Tìm tên, thương hiệu…" value="<?php echo e(request('search')); ?>">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">Tất cả danh mục</option>
                    <option value="hair" <?php echo e(request('category')=='hair'?'selected':''); ?>>Tóc</option>
                    <option value="nail" <?php echo e(request('category')=='nail'?'selected':''); ?>>Nail</option>
                    <option value="skincare" <?php echo e(request('category')=='skincare'?'selected':''); ?>>Chăm sóc da</option>
                    <option value="accessory" <?php echo e(request('category')=='accessory'?'selected':''); ?>>Phụ kiện</option>
                    <option value="other" <?php echo e(request('category')=='other'?'selected':''); ?>>Khác</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="stock" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="low" <?php echo e(request('stock')=='low'?'selected':''); ?>>Sắp hết / Hết hàng</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-primary w-100" type="submit">
                    <i class="bi bi-filter me-1"></i> Lọc
                </button>
            </div>
            <?php if(request()->hasAny(['search','category','stock'])): ?>
            <div class="col-md-1">
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-secondary w-100" title="Xóa lọc">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
            <?php endif; ?>
        </form>
    </div>
</div>


<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if($products->isEmpty()): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
                Chưa có sản phẩm nào.
                <a href="<?php echo e(route('products.create')); ?>" class="d-block mt-2">Thêm sản phẩm đầu tiên</a>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:60px"></th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Thương hiệu</th>
                        <th class="text-end">Giá bán</th>
                        <th class="text-center">Tồn kho</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $stock = $product->stock_quantity;
                        $minStock = $product->min_stock;
                        $isLow = $stock <= $minStock && $stock > 0;
                        $isOut = $stock <= 0;
                        $categoryLabel = [
                            'hair' => '<span class="badge bg-info">Tóc</span>',
                            'nail' => '<span class="badge bg-warning text-dark">Nail</span>',
                            'skincare' => '<span class="badge bg-success">Chăm sóc da</span>',
                            'accessory' => '<span class="badge bg-secondary">Phụ kiện</span>',
                            'other' => '<span class="badge bg-dark">Khác</span>',
                        ][$product->category] ?? '';
                    ?>
                    <tr class="<?php echo e($isOut ? 'table-danger' : ($isLow ? 'table-warning' : '')); ?>">
                        <td>
                            <?php if($img = $product->primaryImage): ?>
                                <img src="<?php echo e(asset('storage/' . $img->image_path)); ?>"
                                     alt="<?php echo e($product->name); ?>"
                                     style="width:50px;height:50px;object-fit:cover;border-radius:8px;"
                                     onerror="this.style.display='none'">
                            <?php else: ?>
                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                     style="width:50px;height:50px;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-semibold"><?php echo e($product->name); ?></div>
                            <?php if($product->description): ?>
                                <div class="small text-muted text-truncate" style="max-width:250px;">
                                    <?php echo e(Str::limit($product->description, 60)); ?>

                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $categoryLabel; ?></td>
                        <td class="text-muted small"><?php echo e($product->brand ?: '—'); ?></td>
                        <td class="text-end fw-semibold"><?php echo e(number_format($product->price, 0, ',', '.')); ?>đ</td>
                        <td class="text-center">
                            <span class="badge <?php echo e($isOut ? 'bg-danger' : ($isLow ? 'bg-warning text-dark' : 'bg-light text-dark border')); ?>">
                                <?php echo e($stock); ?> <?php echo e($product->unit); ?>

                            </span>
                            <?php if($isLow): ?>
                                <div class="small text-muted mt-1">Tối thiểu: <?php echo e($minStock); ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if($product->is_active): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Đang bán</span>
                            <?php else: ?>
                                <span class="badge bg-secondary-subtle text-secondary border">Ngừng bán</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo e(route('products.edit', $product)); ?>"
                                   class="btn btn-outline-primary" title="Sửa">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?php echo e(route('products.show', $product)); ?>"
                                   class="btn btn-outline-secondary" title="Xem chi tiết">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <button type="button" class="btn btn-outline-warning stock-btn"
                                        data-id="<?php echo e($product->id); ?>"
                                        data-name="<?php echo e($product->name); ?>"
                                        data-stock="<?php echo e($product->stock_quantity); ?>"
                                        title="Cập nhật kho">
                                    <i class="bi bi-boxes"></i>
                                </button>
                                <button type="button" class="btn btn-outline-danger delete-btn"
                                        data-id="<?php echo e($product->id); ?>"
                                        data-name="<?php echo e($product->name); ?>"
                                        title="Xóa">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div class="px-3 py-2 border-top">
            <?php echo e($products->withQueryString()->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>


<div class="modal fade" id="stockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-boxes me-1"></i> Cập nhật tồn kho</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="stockForm" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="alert alert-light border mb-3">
                        <strong id="stockProductName"></strong>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Số lượng trong kho</label>
                        <input type="number" name="stock_quantity" id="stockQuantity" class="form-control"
                               min="0" step="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ghi chú (tùy chọn)</label>
                        <input type="text" name="note" class="form-control"
                               placeholder="VD: Nhập thêm 50 sản phẩm">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-check-lg me-1"></i> Cập nhật kho
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">Xác nhận xóa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="bi bi-exclamation-triangle text-danger fs-1 d-block mb-3"></i>
                <p>Xóa sản phẩm <strong id="deleteProductName"></strong>?<br>
                <span class="text-muted small">Hành động này không thể hoàn tác.</span></p>
            </div>
            <div class="modal-footer justify-content-center border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <form id="deleteForm" method="POST">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Xóa
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Stock modal
    document.querySelectorAll('.stock-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('stockProductName').textContent = this.dataset.name;
            document.getElementById('stockQuantity').value = this.dataset.stock;
            document.getElementById('stockForm').action = '/products/' + this.dataset.id + '/stock';
            new bootstrap.Modal(document.getElementById('stockModal')).show();
        });
    });

    // Delete modal
    document.querySelectorAll('.delete-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.getElementById('deleteProductName').textContent = this.dataset.name;
            document.getElementById('deleteForm').action = '/products/' + this.dataset.id;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        });
    });

    // AJAX delete
    document.getElementById('deleteForm').addEventListener('submit', function(e) {
        e.preventDefault();
        var form = this;
        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: new FormData(form),
        }).then(function(res) { return res.json(); })
          .then(function(data) {
              if (data.success || data.message) {
                  window.location.reload();
              }
          })
          .catch(function() {
              window.location.reload();
          });
    });

    // AJAX stock update
    document.getElementById('stockForm').addEventListener('submit', function(e) {
        e.preventDefault();
        var form = this;
        fetch(form.action, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
            body: new FormData(form),
        }).then(function(res) { return res.json(); })
          .then(function(data) {
              if (data.success) {
                  window.location.reload();
              }
          });
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/dashboard/products/index.blade.php ENDPATH**/ ?>