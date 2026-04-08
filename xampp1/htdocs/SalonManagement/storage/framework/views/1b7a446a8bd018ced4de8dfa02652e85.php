<?php $__env->startSection('title', 'Services - OG Salon'); ?>

<?php $__env->startSection('content'); ?>
<h1>Danh sách dịch vụ</h1>

<?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<a href="<?php echo e(route('services.create')); ?>" class="btn btn-primary mb-3">Thêm dịch vụ mới</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th><th>Hạng mục</th><th>Tên</th><th>Giá</th><th>Thời lượng (phút)</th><th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($service->id); ?></td>
            <td><?php echo e($service->category); ?></td>
            <td><?php echo e($service->name); ?></td>
            <td><?php echo e(number_format($service->price)); ?>đ</td>
            <td><?php echo e($service->duration); ?></td>
            <td>
                <button class="btn btn-sm btn-warning edit-btn" data-id="<?php echo e($service->id); ?>" data-name="<?php echo e($service->name); ?>" data-category="<?php echo e($service->category); ?>" data-price="<?php echo e($service->price); ?>" data-duration="<?php echo e($service->duration); ?>">Sửa</button>
                <form action="<?php echo e(route('services.destroy', $service)); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Xóa dịch vụ này?')">Xóa</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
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

<?php $__env->startPush('scripts'); ?>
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
                    delForm.innerHTML = '<?php echo csrf_field(); ?> <?php echo method_field("DELETE"); ?>';
                    document.body.appendChild(delForm);
                    delForm.submit();
                }
            };
            new bootstrap.Modal(document.getElementById('editServiceModal')).show();
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/dashboard/services/index.blade.php ENDPATH**/ ?>