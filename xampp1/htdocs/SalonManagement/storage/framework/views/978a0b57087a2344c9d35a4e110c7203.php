<?php $__env->startSection('title', 'Đổi mật khẩu - OG Salon'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="list-group shadow-sm rounded-3 overflow-hidden client-sidebar">
                <a href="<?php echo e(route('customer.profile')); ?>" class="list-group-item list-group-item-action">
                    <i class="bi bi-person me-2"></i>Tài khoản của tôi
                </a>
                <a href="<?php echo e(route('customer.history')); ?>" class="list-group-item list-group-item-action">
                    <i class="bi bi-clock-history me-2"></i>Lịch sử dịch vụ
                </a>
                <a href="<?php echo e(route('customer.profile.change-password')); ?>" class="list-group-item list-group-item-action active">
                    <i class="bi bi-key me-2"></i>Đổi mật khẩu
                </a>
                <form method="POST" action="<?php echo e(route('customer.logout')); ?>" class="m-0"
                      onsubmit="return confirm('Bạn có chắc muốn đăng xuất?');">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="list-group-item list-group-item-action text-danger border-0 w-100 text-start rounded-0 bg-white">
                        <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if($isGoogleAccount): ?>
                <!-- Google Account - No password set -->
                <div class="card shadow-sm border-0" style="border-radius:16px;">
                    <div class="card-header text-white border-0 py-3" style="background:var(--salon);border-radius:16px 16px 0 0;">
                        <h5 class="mb-0"><i class="bi bi-key me-2"></i>Đặt mật khẩu</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            Bạn đang sử dụng tài khoản Google. Đặt mật khẩu để có thể đăng nhập bằng email.
                        </div>

                        <form method="POST" action="<?php echo e(route('customer.profile.reset-password')); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="mb-3">
                                <label for="password" class="form-label">Mật khẩu mới <span class="text-danger">*</span></label>
                                <input type="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="password" name="password" required minlength="6">
                                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                                <input type="password" class="form-control"
                                       id="password_confirmation" name="password_confirmation" required minlength="6">
                            </div>

                            <button type="submit" class="btn btn-salon rounded-pill px-4">
                                <i class="bi bi-check2 me-1"></i>Đặt mật khẩu
                            </button>
                        </form>
                    </div>
                </div>
            <?php elseif(session('change_password_verified')): ?>
                <!-- OTP Verified - Show password form -->
                <div class="card shadow-sm border-0" style="border-radius:16px;">
                    <div class="card-header text-white border-0 py-3" style="background:var(--salon);border-radius:16px 16px 0 0;">
                        <h5 class="mb-0"><i class="bi bi-key me-2"></i>Đổi mật khẩu</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-2"></i>
                            Mã OTP đã được xác thực. Vui lòng nhập mật khẩu mới.
                        </div>

                        <form method="POST" action="<?php echo e(route('customer.profile.reset-password')); ?>">
                            <?php echo csrf_field(); ?>

                            <div class="mb-3">
                                <label for="current_password" class="form-label">Mật khẩu hiện tại <span class="text-danger">*</span></label>
                                <input type="password" class="form-control <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="current_password" name="current_password" required>
                                <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Mật khẩu mới <span class="text-danger">*</span></label>
                                <input type="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="password" name="password" required minlength="6">
                                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                                <input type="password" class="form-control"
                                       id="password_confirmation" name="password_confirmation" required minlength="6">
                            </div>

                            <button type="submit" class="btn btn-salon rounded-pill px-4">
                                <i class="bi bi-check2 me-1"></i>Đổi mật khẩu
                            </button>
                            <a href="<?php echo e(route('customer.profile')); ?>" class="btn btn-outline-secondary rounded-pill ms-2">Hủy</a>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <!-- OTP Verification Step -->
                <div class="card shadow-sm border-0" style="border-radius:16px;">
                    <div class="card-header text-white border-0 py-3" style="background:var(--salon);border-radius:16px 16px 0 0;">
                        <h5 class="mb-0"><i class="bi bi-key me-2"></i>Đổi mật khẩu</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">
                            Để đổi mật khẩu, vui lòng xác thực bằng mã OTP gửi đến email:
                            <strong><?php echo e($customer->email); ?></strong>
                        </p>

                        <?php if(session('error')): ?>
                            <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
                        <?php endif; ?>

                        <!-- OTP Send Button (visible before OTP is sent) -->
                        <div id="sendOtpSection" class="text-center mb-4">
                            <p class="text-muted mb-3">Nhấn nút bên dưới để nhận mã OTP qua email.</p>
                            <button type="button" class="btn btn-salon rounded-pill px-5" id="sendOtpBtn" onclick="sendOtp()">
                                <i class="bi bi-envelope-paper me-2"></i>Gửi mã OTP
                            </button>
                        </div>

                        <form method="POST" action="<?php echo e(route('customer.profile.verify-otp')); ?>" id="otpForm">
                            <?php echo csrf_field(); ?>
                            <div class="mb-4">
                                <label for="otp" class="form-label fw-semibold">Mã OTP</label>
                                <div class="d-flex gap-2 justify-content-center">
                                    <input type="text" class="form-control form-control-lg text-center fs-3 tracking-widest otp-input"
                                           id="otp1" maxlength="1" pattern="[0-9]" inputmode="numeric"
                                           style="width: 50px;" required autofocus>
                                    <input type="text" class="form-control form-control-lg text-center fs-3 tracking-widest otp-input"
                                           id="otp2" maxlength="1" pattern="[0-9]" inputmode="numeric"
                                           style="width: 50px;">
                                    <input type="text" class="form-control form-control-lg text-center fs-3 tracking-widest otp-input"
                                           id="otp3" maxlength="1" pattern="[0-9]" inputmode="numeric"
                                           style="width: 50px;">
                                    <input type="text" class="form-control form-control-lg text-center fs-3 tracking-widest otp-input"
                                           id="otp4" maxlength="1" pattern="[0-9]" inputmode="numeric"
                                           style="width: 50px;">
                                    <input type="text" class="form-control form-control-lg text-center fs-3 tracking-widest otp-input"
                                           id="otp5" maxlength="1" pattern="[0-9]" inputmode="numeric"
                                           style="width: 50px;">
                                    <input type="text" class="form-control form-control-lg text-center fs-3 tracking-widest otp-input"
                                           id="otp6" maxlength="1" pattern="[0-9]" inputmode="numeric"
                                           style="width: 50px;">
                                </div>
                                <input type="hidden" name="otp" id="otpFull" value="">
                                <?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="text-danger mt-2 text-center"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="mb-4 text-center">
                                <p class="text-muted mb-1">Mã có hiệu lực trong <span id="timer" class="fw-bold text-danger">5:00</span></p>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-salon btn-lg rounded-pill px-5" id="verifyBtn">
                                    <i class="bi bi-check-circle me-2"></i>Xác thực OTP
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="text-muted mb-2">Chưa nhận được mã?</p>
                            <button type="button" class="btn btn-outline-secondary" id="resendBtn" onclick="resendOtp()">
                                <i class="bi bi-arrow-clockwise me-1"></i>Gửi lại mã
                            </button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function setupOtpInputs() {
    const inputs = ['otp1', 'otp2', 'otp3', 'otp4', 'otp5', 'otp6'];
    const hiddenOtp = document.getElementById('otpFull');

    if (!hiddenOtp) return;

    inputs.forEach((id, index) => {
        const input = document.getElementById(id);
        if (!input) return;

        input.addEventListener('input', (e) => {
            const value = e.target.value.replace(/\D/g, '');
            e.target.value = value.slice(-1);

            if (value && index < inputs.length - 1) {
                document.getElementById(inputs[index + 1])?.focus();
            }

            hiddenOtp.value = inputs.map(i => document.getElementById(i)?.value || '').join('');
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !e.target.value && index > 0) {
                document.getElementById(inputs[index - 1])?.focus();
            }
        });

        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const paste = (e.clipboardData || window.clipboardData).getData('text');
            const digits = paste.replace(/\D/g, '').slice(0, 6);

            digits.split('').forEach((digit, i) => {
                const el = document.getElementById(inputs[i]);
                if (el) el.value = digit;
            });

            hiddenOtp.value = digits;
            const focusIndex = Math.min(digits.length, inputs.length - 1);
            document.getElementById(inputs[focusIndex])?.focus();
        });
    });
}

let timerValue = 300; // 5 minutes
let timerInterval;

function startTimer() {
    updateTimerDisplay();
    timerInterval = setInterval(() => {
        timerValue--;
        updateTimerDisplay();
        if (timerValue <= 0) {
            clearInterval(timerInterval);
            const timerEl = document.getElementById('timer');
            if (timerEl) {
                timerEl.textContent = 'Hết hạn';
                timerEl.classList.add('text-danger');
            }
        }
    }, 1000);
}

function updateTimerDisplay() {
    const minutes = Math.floor(timerValue / 60);
    const seconds = timerValue % 60;
    const timerEl = document.getElementById('timer');
    if (timerEl) {
        timerEl.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
    }
}

async function sendOtp() {
    const btn = document.getElementById('sendOtpBtn');
    if (!btn) return;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang gửi...';

    try {
        const response = await fetch('<?php echo e(route('customer.profile.send-otp')); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json',
            }
        });

        const data = await response.json();

        if (data.success) {
            // Hide send section, show form
            const sendSection = document.getElementById('sendOtpSection');
            if (sendSection) sendSection.style.display = 'none';

            // Start timer and focus first input
            startTimer();
            document.getElementById('otp1')?.focus();

            alert(data.message);

            // Dev mode: show OTP
            <?php if(config('app.debug')): ?>
            if (data.otp) {
                alert('Mã OTP của bạn (Dev mode): ' + data.otp);
            }
            <?php endif; ?>
        } else {
            alert(data.message || 'Không thể gửi mã OTP.');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-envelope-paper me-2"></i>Thử lại';
        }
    } catch (error) {
        alert('Đã xảy ra lỗi kết nối.');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-envelope-paper me-2"></i>Thử lại';
    }
}

async function resendOtp() {
    const resendBtn = document.getElementById('resendBtn');
    if (!resendBtn) return;

    resendBtn.disabled = true;
    resendBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang gửi...';

    try {
        const response = await fetch('<?php echo e(route('customer.profile.resend-otp')); ?>', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json',
            }
        });

        const data = await response.json();

        if (data.success) {
            // Reset timer
            timerValue = 300;
            clearInterval(timerInterval);
            startTimer();

            // Clear inputs
            ['otp1', 'otp2', 'otp3', 'otp4', 'otp5', 'otp6'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.value = '';
            });
            const hiddenOtp = document.getElementById('otpFull');
            if (hiddenOtp) hiddenOtp.value = '';
            document.getElementById('otp1')?.focus();

            // Show message
            alert(data.message);

            // Dev mode: show OTP
            <?php if(config('app.debug')): ?>
            if (data.otp) {
                alert('Mã OTP mới: ' + data.otp);
            }
            <?php endif; ?>
        } else {
            alert(data.message || 'Không thể gửi lại mã.');
        }
    } catch (error) {
        alert('Đã xảy ra lỗi.');
    } finally {
        resendBtn.disabled = false;
        resendBtn.innerHTML = '<i class="bi bi-arrow-clockwise me-1"></i>Gửi lại mã';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    setupOtpInputs();
    // Timer will be started by sendOtp() after successful OTP send
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.client', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/store/profile/change-password.blade.php ENDPATH**/ ?>