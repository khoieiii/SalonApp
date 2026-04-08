@extends('layouts.client')

@section('title', 'Xác thực OTP - OG Salon')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="display-4 mb-3">
                            <i class="bi bi-shield-check text-primary"></i>
                        </div>
                        <h4 class="fw-bold">Xác thực tài khoản</h4>
                        <p class="text-muted small">
                            Nhập mã OTP đã gửi đến email<br>
                            <strong class="text-primary">{{ $customer->email }}</strong>
                        </p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-circle me-2"></i>
                            {{ session('warning') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('customer.verify-otp.post') }}" id="otpForm">
                        @csrf
                        <div class="mb-4">
                            <label for="otp" class="form-label fw-semibold">Mã OTP</label>
                            <div class="d-flex gap-2">
                                <input type="text"
                                       class="form-control form-control-lg text-center fs-3 tracking-widest"
                                       id="otp1" maxlength="1" pattern="[0-9]" inputmode="numeric"
                                       style="width: 50px; letter-spacing: 5px;"
                                       required autofocus>
                                <input type="text"
                                       class="form-control form-control-lg text-center fs-3 tracking-widest"
                                       id="otp2" maxlength="1" pattern="[0-9]" inputmode="numeric"
                                       style="width: 50px; letter-spacing: 5px;">
                                <input type="text"
                                       class="form-control form-control-lg text-center fs-3 tracking-widest"
                                       id="otp3" maxlength="1" pattern="[0-9]" inputmode="numeric"
                                       style="width: 50px; letter-spacing: 5px;">
                                <input type="text"
                                       class="form-control form-control-lg text-center fs-3 tracking-widest"
                                       id="otp4" maxlength="1" pattern="[0-9]" inputmode="numeric"
                                       style="width: 50px; letter-spacing: 5px;">
                                <input type="text"
                                       class="form-control form-control-lg text-center fs-3 tracking-widest"
                                       id="otp5" maxlength="1" pattern="[0-9]" inputmode="numeric"
                                       style="width: 50px; letter-spacing: 5px;">
                                <input type="text"
                                       class="form-control form-control-lg text-center fs-3 tracking-widest"
                                       id="otp6" maxlength="1" pattern="[0-9]" inputmode="numeric"
                                       style="width: 50px; letter-spacing: 5px;">
                            </div>
                            <input type="hidden" name="otp" id="otpFull" value="">
                            @error('otp')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <div id="countdown" class="text-center">
                                <p class="text-muted mb-1">
                                    Mã có hiệu lực trong <span id="timer" class="fw-bold text-danger">5:00</span>
                                </p>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" id="verifyBtn">
                            <i class="bi bi-check-circle me-2"></i>Xác thực
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted mb-2">Bạn chưa nhận được mã?</p>
                        <button type="button" class="btn btn-outline-secondary" id="resendBtn" onclick="resendOtp()">
                            <i class="bi bi-arrow-clockwise me-1"></i>Gửi lại mã
                        </button>
                    </div>

                    <div class="text-center mt-3">
                        <a href="{{ route('customer.register') }}" class="text-decoration-none small">
                            <i class="bi bi-arrow-left me-1"></i>Đăng ký tài khoản mới
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const remainingSeconds = {{ $remainingSeconds }};
let timerValue = remainingSeconds > 0 ? remainingSeconds : 300; // Default 5 minutes
let timerInterval;

function startTimer() {
    updateTimerDisplay();
    timerInterval = setInterval(() => {
        timerValue--;
        updateTimerDisplay();
        if (timerValue <= 0) {
            clearInterval(timerInterval);
            document.getElementById('timer').textContent = 'Hết hạn';
            document.getElementById('timer').classList.add('text-danger');
        }
    }, 1000);
}

function updateTimerDisplay() {
    const minutes = Math.floor(timerValue / 60);
    const seconds = timerValue % 60;
    document.getElementById('timer').textContent =
        `${minutes}:${seconds.toString().padStart(2, '0')}`;
}

function setupOtpInputs() {
    const inputs = ['otp1', 'otp2', 'otp3', 'otp4', 'otp5', 'otp6'];
    const hiddenOtp = document.getElementById('otpFull');

    inputs.forEach((id, index) => {
        const input = document.getElementById(id);

        input.addEventListener('input', (e) => {
            const value = e.target.value.replace(/\D/g, '');
            e.target.value = value.slice(-1);

            if (value && index < inputs.length - 1) {
                document.getElementById(inputs[index + 1]).focus();
            }

            // Update hidden field
            hiddenOtp.value = inputs.map(i => document.getElementById(i).value).join('');
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !e.target.value && index > 0) {
                document.getElementById(inputs[index - 1]).focus();
            }
        });

        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const paste = (e.clipboardData || window.clipboardData).getData('text');
            const digits = paste.replace(/\D/g, '').slice(0, 6);

            digits.split('').forEach((digit, i) => {
                if (inputs[i]) {
                    document.getElementById(inputs[i]).value = digit;
                }
            });

            hiddenOtp.value = digits;

            if (digits.length === 6) {
                document.getElementById('otp6').focus();
            } else if (inputs[digits.length]) {
                document.getElementById(inputs[digits.length]).focus();
            }
        });
    });
}

async function resendOtp() {
    const resendBtn = document.getElementById('resendBtn');
    resendBtn.disabled = true;
    resendBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Đang gửi...';

    try {
        const response = await fetch('{{ route('customer.resend-otp') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        });

        const data = await response.json();

        if (data.success) {
            // Reset timer
            timerValue = 300;
            clearInterval(timerInterval);
            startTimer();

            // Show message
            alert(data.message);

            // Focus first input
            document.getElementById('otp1').value = '';
            document.getElementById('otp2').value = '';
            document.getElementById('otp3').value = '';
            document.getElementById('otp4').value = '';
            document.getElementById('otp5').value = '';
            document.getElementById('otp6').value = '';
            document.getElementById('otpFull').value = '';
            document.getElementById('otp1').focus();

            // Show debug OTP in dev mode
            @if(config('app.debug'))
            if (data.otp) {
                alert('Mã OTP mới: ' + data.otp);
            }
            @endif
        } else {
            alert(data.message || 'Không thể gửi lại mã. Vui lòng thử lại.');
        }
    } catch (error) {
        alert('Đã xảy ra lỗi. Vui lòng thử lại.');
    } finally {
        resendBtn.disabled = false;
        resendBtn.innerHTML = '<i class="bi bi-arrow-clockwise me-1"></i>Gửi lại mã';
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    setupOtpInputs();
    startTimer();
    document.getElementById('otp1').focus();
});
</script>
@endpush
