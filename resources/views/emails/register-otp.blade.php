<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xác nhận đăng ký Book Store</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6fa; padding: 30px; color: #1e293b;">
    <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 14px; padding: 32px; border: 1px solid #e5e7eb;">
        <h2 style="margin-top: 0; color: #4f46e5;">Book Store — Xác nhận đăng ký</h2>
        <p>Xin chào <strong>{{ $fullname }}</strong>,</p>
        <p>Cảm ơn bạn đã đăng ký tài khoản tại <strong>Book Store</strong>. Vui lòng nhập mã OTP bên dưới để hoàn tất xác nhận email:</p>

        <div style="text-align: center; margin: 28px 0;">
            <span style="display: inline-block; font-size: 32px; font-weight: bold; letter-spacing: 8px; padding: 14px 28px; background: #eef2ff; color: #4f46e5; border-radius: 12px; border: 1px dashed #818cf8;">
                {{ $otp }}
            </span>
        </div>

        <p style="font-size: 14px; color: #64748b;">
            Mã OTP có hiệu lực trong vòng <strong>{{ $expiresMinutes }} phút</strong>. Không chia sẻ mã này cho bất kỳ ai.
        </p>
        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 24px 0;">
        <p style="font-size: 12px; color: #94a3b8; margin-bottom: 0;">
            Nếu bạn không thực hiện yêu cầu đăng ký này, vui lòng bỏ qua email này.
        </p>
    </div>
</body>
</html>
