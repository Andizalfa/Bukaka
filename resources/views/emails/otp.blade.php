<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .email-container { max-width: 600px; margin: 40px auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
        .header { background-color: #0066B3; padding: 30px; text-align: center; }
        .header h1 { color: #ffffff; margin: 0; font-size: 24px; }
        .content { padding: 40px 30px; }
        .content h2 { color: #333333; margin-top: 0; }
        .content p { color: #666666; line-height: 1.6; margin: 15px 0; }
        .otp-box { background-color: #f8f9fa; border: 2px dashed #0066B3; border-radius: 8px; padding: 25px; text-align: center; margin: 30px 0; }
        .otp-code { font-size: 36px; font-weight: bold; color: #0066B3; letter-spacing: 8px; margin: 10px 0; }
        .otp-label { color: #666666; font-size: 14px; margin-bottom: 10px; }
        .warning { background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0; color: #856404; }
        .footer { background-color: #f8f9fa; padding: 20px; text-align: center; color: #666666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1> OTP Verification</h1>
        </div>
        <div class="content">
            <h2>Hello, {{ $userName }}!</h2>
            <p>You have requested to log in to your Bukaka Inventory account. Please use the following One-Time Password (OTP) to verify your identity:</p>
            <div class="otp-box">
                <div class="otp-label">Your OTP Code</div>
                <div class="otp-code">{{ $otpCode }}</div>
            </div>
            <p><strong>Important:</strong> This OTP code is valid for <strong>5 minutes</strong> only.</p>
            <div class="warning">
                 <strong>Security Notice:</strong> If you did not request this code, please ignore this email and ensure your account is secure.
            </div>
            <p>Thank you for using Bukaka Inventory System.</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Bukaka Inventory. All rights reserved.</p>
            <p>This is an automated email. Please do not reply to this message.</p>
        </div>
    </div>
</body>
</html>
