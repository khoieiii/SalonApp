<?php $__env->startSection('title', 'Clients - OG Salon'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Danh sách khách hàng</h1>
    <span class="badge text-bg-light border" id="clientCountBadge">Tổng: <?php echo e($customers->count()); ?> khách</span>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <div class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control" id="clientSearchInput"
                        placeholder="Tìm theo tên hoặc SĐT..." autocomplete="off">
                </div>
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-outline-secondary w-100" id="clientClearBtn" type="button">
                    <i class="bi bi-x-lg"></i> Xóa
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Khách hàng</th>
                        <th>Liên hệ</th>
                        <th>Lượt đặt</th>
                        <th>Tổng chi tiêu</th>
                        <th>Cuộc hẹn gần nhất</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody id="clientTableBody">
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rawRows = [
        <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $latestAppointment = $customer->latestAppointment;
            $appointmentTime = $latestAppointment?->appointment_date ? $latestAppointment->appointment_date->format('d/m/Y') : null;
            $appointmentService = $latestAppointment?->service?->name;
            $latestLabel = $appointmentTime ? $appointmentTime . ($appointmentService ? ' - ' . $appointmentService : '') : 'Chưa có cuộc hẹn';
            $totalSpent = $customer->appointments->sum('paid_amount');
            $totalBookings = $customer->appointments->count();
        ?>
        {
            id: <?php echo e($customer->id); ?>,
            name: <?php echo e(Js::from($customer->name ?? 'Khách hàng')); ?>,
            phone: <?php echo e(Js::from($customer->phone ?? 'Chưa cập nhật')); ?>,
            email: <?php echo e(Js::from($customer->email ?? '')); ?>,
            latest: <?php echo e(Js::from($latestLabel)); ?>,
            totalBookings: <?php echo e($totalBookings); ?>,
            totalSpent: <?php echo e($totalSpent); ?>,
        },
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        null,
        <?php endif; ?>
    ].filter(Boolean);

    const tbody = document.getElementById('clientTableBody');
    const countBadge = document.getElementById('clientCountBadge');
    const searchInput = document.getElementById('clientSearchInput');
    const clearBtn = document.getElementById('clientClearBtn');

    function formatCurrency(num) {
        return new Intl.NumberFormat('vi-VN').format(num || 0);
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function stripVNI(str) {
        return (str || '').toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');
    }

    function buildRow(customer) {
        const tr = document.createElement('tr');
        tr.className = 'client-row';
        tr.dataset.name = customer.name;
        tr.dataset.phone = customer.phone;
        tr.dataset.latest = customer.latest;
        tr.innerHTML = `
            <td>
                <div class="fw-semibold">${escapeHtml(customer.name)}</div>
            </td>
            <td>
                <div><i class="bi bi-telephone text-muted me-1"></i>${escapeHtml(customer.phone)}</div>
                ${customer.email ? '<div class="small text-muted"><i class="bi bi-envelope me-1"></i>' + escapeHtml(customer.email) + '</div>' : ''}
            </td>
            <td><span class="badge bg-primary">${customer.totalBookings}</span></td>
            <td><strong class="text-danger">${formatCurrency(customer.totalSpent)}đ</strong></td>
            <td class="small text-muted">${escapeHtml(customer.latest)}</td>
            <td class="text-end">
                <a href="<?php echo e(route('clients.show', $customer->id)); ?>" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye me-1"></i>Xem
                </a>
                <?php if(auth()->guard('staff')->user()?->role === 'admin'): ?>
                <a href="<?php echo e(route('clients.edit', $customer->id)); ?>" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-pencil me-1"></i>Sửa
                </a>
                <?php endif; ?>
            </td>
        `;
        return tr;
    }

    const emptyMsg = '<tr><td colspan="6" class="text-center text-muted py-4">Chưa có dữ liệu khách hàng.</td></tr>';
    const noResultMsg = '<tr><td colspan="6" class="text-center text-muted py-4">Không tìm thấy khách hàng phù hợp.</td></tr>';

    function filterClients(query) {
        const q = stripVNI(query.trim());
        const filtered = q ? rawRows.filter(c => {
            return stripVNI(c.name).includes(q) || stripVNI(c.phone).includes(q);
        }) : rawRows;

        tbody.innerHTML = '';
        if (filtered.length === 0) {
            tbody.innerHTML = rawRows.length === 0 ? emptyMsg : noResultMsg;
        } else {
            filtered.forEach(c => tbody.appendChild(buildRow(c)));
        }
        countBadge.textContent = 'Tổng: ' + filtered.length + ' khách';
    }

    // Initial render
    filterClients('');

    searchInput.addEventListener('input', function () { filterClients(this.value); });
    clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        filterClients('');
        searchInput.focus();
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/dashboard/clients/index.blade.php ENDPATH**/ ?>