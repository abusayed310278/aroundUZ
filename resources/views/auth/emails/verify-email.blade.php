<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email - AroundUz</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #0ea5e9 0%, #3b82f6 100%);
            padding: 40px 30px;
            text-align: center;
        }
        .logo {
            width: 60px;
            height: 60px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .logo-text {
            font-size: 32px;
            color: #ffffff;
            font-weight: bold;
        }
        .header h1 {
            color: #ffffff;
            font-size: 28px;
            margin-bottom: 10px;
        }
        .header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
        }
        .content {
            padding: 40px 30px;
        }
        .content p {
            color: #4b5563;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .verify-button {
            display: inline-block;
            background: linear-gradient(135deg, #0ea5e9 0%, #3b82f6 100%);
            color: #ffffff;
            text-decoration: none;
            padding: 16px 40px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            margin: 20px 0;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
            transition: transform 0.2s;
        }
        .verify-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(14, 165, 233, 0.4);
        }
        .button-container {
            text-align: center;
            margin: 30px 0;
        }
        .info-box {
            background-color: #eff6ff;
            border-left: 4px solid #0ea5e9;
            padding: 16px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .info-box p {
            color: #1e40af;
            font-size: 14px;
            margin: 0;
        }
        .alternative-link {
            background-color: #f9fafb;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .alternative-link p {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .alternative-link code {
            background-color: #ffffff;
            padding: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            display: block;
            word-break: break-all;
            font-size: 12px;
            color: #374151;
        }
        .footer {
            background-color: #f9fafb;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }
        .footer p {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 8px;
        }
        .social-links {
            margin: 20px 0;
        }
        .social-links a {
            display: inline-block;
            margin: 0 8px;
            color: #0ea5e9;
            text-decoration: none;
            font-size: 14px;
        }
        .warning {
            color: #dc2626;
            font-size: 13px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <!-- Header -->
    <div class="header">
        <div class="logo">
            <span class="logo-text">AU</span>
        </div>
        <h1>Verify Your Email</h1>
        <p>Welcome to AroundUz!</p>
    </div>

    <!-- Content -->
    <div class="content">
        <p>Hello,</p>

        <p>Thank you for registering with <strong>AroundUz</strong>! We're excited to have you on board.</p>

        <p>To complete your registration, please verify your email address by clicking the button below:</p>

        <!-- Verify Button -->
        <div class="button-container">
            <a href="{{ $verificationUrl }}" class="verify-button">
                ✓ Verify My Email
            </a>
        </div>

        <!-- Info Box -->
        <div class="info-box">
            <p><strong>⏱️ Important:</strong> This verification link will expire in <strong>15 minutes</strong> for security reasons.</p>
        </div>

        <p>After verifying your email, you'll be redirected back to the registration page to complete the process.</p>

        <!-- Alternative Link -->
        <div class="alternative-link">
            <p><strong>Button not working?</strong> Copy and paste this link into your browser:</p>
            <code>{{ $verificationUrl }}</code>
        </div>

        <p class="warning"><strong>⚠️ Didn't request this?</strong> If you didn't create an account with AroundUz, please ignore this email.</p>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p><strong>AroundUz</strong> - Your Gateway to Amazing Travel Experiences</p>
        <p>Connecting Travelers with Local Guides & Agencies</p>

        <div class="social-links">
            <a href="#">About Us</a> •
            <a href="#">Contact</a> •
            <a href="#">Help Center</a>
        </div>

        <p style="margin-top: 20px; color: #9ca3af; font-size: 12px;">
            © {{ date('Y') }} AroundUz. All rights reserved.
        </p>
    </div>
</div>
</body>
</html>
