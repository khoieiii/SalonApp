<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mã xác thực OTP</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 30px;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #630478;
        }
        .subtitle {
            color: #666;
            margin-top: 5px;
        }
        .otp-box {
            background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%);
            border: 2px dashed #d4a0e0;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            margin: 25px 0;
        }
        .otp-label {
            color: #630478;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .otp-code {
            font-size: 36px;
            font-weight: bold;
            color: #630478;
            letter-spacing: 8px;
            margin: 0;
        }
        .warning {
            color: #d97706;
            font-size: 13px;
            margin-top: 20px;
        }
        .footer {
            text-align: center;
            color: #999;
            font-size: 12px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="logo">OG SALON</div>
            <div class="subtitle">Xác thực tài khoản</div>
        </div>

        <p>Xin chào <strong><?php echo e($customer->name); ?></strong>,</p>

        <p>Bạn đã yêu cầu mã xác thực để <?php echo e(isset($purpose) ? $purpose : 'xác thực tài khoản'); ?> tại OG Salon. Mã OTP của bạn là:</p>

        <div class="otp-box">
            <div class="otp-label">Mã xác thực (OTP)</div>
            <p class="otp-code"><?php echo e($otp); ?></p>
        </div>

        <p class="warning">
            ⚠️ Mã này có hiệu lực trong <strong><?php echo e($expiresMinutes ?? 5); ?> phút</strong>.<br>
            Vui lòng không chia sẻ mã này với bất kỳ ai.
        </p>

        <p>Nếu bạn không yêu cầu mã này, vui lòng bỏ qua email này.</p>

        <div class="footer">
            <p>OG Salon - Nơi làm đẹp của bạn</p>
            <p>Email này được gửi tự động, vui lòng không trả lời.</p>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\User\xampp1\htdocs\SalonManagement\resources\views/emails/otp-verification.blade.php ENDPATH**/ ?>