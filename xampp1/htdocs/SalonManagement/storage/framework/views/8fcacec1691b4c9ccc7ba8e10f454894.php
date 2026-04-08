<?php $__env->startSection('title', 'Employees - OG Salon'); ?>

<?php $__env->startSection('content'); ?>
<h1>Danh sách nhân viên</h1>

<?php if(session('success')): ?>
    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<div class="d-flex gap-2 mb-3">
    <a href="<?php echo e(route('staff.create')); ?>" class="btn btn-primary">Thêm nhân viên mới</a>
    <a href="<?php echo e(route('staff.work-schedule')); ?>" class="btn btn-outline-primary">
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
        <?php $__currentLoopData = $staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($member->id); ?></td>
            <td><?php echo e($member->name); ?></td>
            <td><?php echo e($member->email); ?></td>
            <td><?php echo e($member->phone); ?></td>
            <td><?php echo e($member->specialty ?? 'N/A'); ?></td>
            <td><span class="badge bg-<?php echo e($member->role == 'admin' ? 'danger' : ($member->role == 'general' ? 'warning' : 'secondary')); ?>"><?php echo e(ucfirst($member->role)); ?></span></td>
            <td>
                <a href="<?php echo e(route('staff.edit', $member)); ?>" class="btn btn-sm btn-warning">Sửa</a>
                <form action="<?php echo e(route('staff.destroy', $member)); ?>" method="POST" style="display:inline;">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Xóa nhân viên này?')">Xóa</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>

<?php $__env->startPush('scripts'); ?>
<script>
    setTimeout(function() {
        document.querySelectorAll('.alert-success').forEach(function(el) {
            el.style.transition = 'opacity 0.5s ease-out';
            el.style.opacity = '0';
            setTimeout(function(){ el.remove(); }, 500);
        });
    }, 5000);
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/dashboard/staff/index.blade.php ENDPATH**/ ?>