<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 0;
            background-color: #f3f4f6;
        }
        .email-container {
            background-color: #ffffff;
            margin: 20px auto;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        .logo {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 16px;
            padding: 10px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .header p {
            margin: 10px 0 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 18px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 20px;
        }
        .message {
            color: #4b5563;
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 30px;
        }
        .button-container {
            text-align: center;
            margin: 35px 0;
        }
        .reset-button {
            display: inline-block;
            padding: 16px 40px;
            background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 4px 12px rgba(158, 28, 96, 0.3);
            transition: all 0.3s ease;
        }
        .reset-button:hover {
            box-shadow: 0 6px 16px rgba(158, 28, 96, 0.4);
            transform: translateY(-2px);
        }
        .info-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 20px;
            margin: 25px 0;
            border-radius: 8px;
        }
        .info-box p {
            margin: 0;
            color: #78350f;
            font-size: 14px;
        }
        .info-box ul {
            margin: 10px 0 0 0;
            padding-left: 20px;
            color: #78350f;
        }
        .info-box li {
            margin: 5px 0;
        }
        .alternative-link {
            background: #f3f4f6;
            padding: 20px;
            margin: 25px 0;
            border-radius: 8px;
            word-break: break-all;
        }
        .alternative-link p {
            margin: 0 0 10px 0;
            font-size: 13px;
            color: #6b7280;
        }
        .alternative-link a {
            color: #9E1C60;
            font-size: 13px;
            word-break: break-all;
        }
        .footer {
            background: #1f2937;
            color: #9ca3af;
            padding: 30px;
            text-align: center;
            font-size: 13px;
            line-height: 1.6;
        }
        .footer strong {
            color: #e5e7eb;
            display: block;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .footer p {
            margin: 8px 0;
        }
        .divider {
            height: 1px;
            background: #e5e7eb;
            margin: 30px 0;
        }
        @media only screen and (max-width: 600px) {
            .content {
                padding: 30px 20px;
            }
            .header {
                padding: 30px 20px;
            }
            .header h1 {
                font-size: 24px;
            }
            .reset-button {
                padding: 14px 30px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="logo">
                <img src="{{ asset('images/logos/aamusted_logo.jpg') }}" alt="AAMUSTED Logo">
            </div>
            <h1>🔐 Password Reset</h1>
            <p>AAMUSTED Alumni Association</p>
        </div>
        
        <div class="content">
            <p class="greeting">Hello {{ $user->name ?? $user->full_name ?? 'Alumni Member' }},</p>
            
            <p class="message">
                You are receiving this email because we received a password reset request for your AAMUSTED Alumni account.
            </p>
            
            <div class="button-container">
                <a href="{{ $resetUrl }}" class="reset-button">Reset Password</a>
            </div>
            
            <div class="info-box">
                <p><strong>⚠️ Important Security Information:</strong></p>
                <ul>
                    <li>This password reset link will expire in <strong>{{ $count }} minutes</strong></li>
                    <li>If you did not request a password reset, please ignore this email</li>
                    <li>Your password will remain unchanged unless you click the button above</li>
                    <li>Never share your password or reset link with anyone</li>
                </ul>
            </div>
            
            <div class="divider"></div>
            
            <p class="message">
                If you're having trouble clicking the "Reset Password" button, copy and paste the URL below into your web browser:
            </p>
            
            <div class="alternative-link">
                <p><strong>Alternative Link:</strong></p>
                <a href="{{ $resetUrl }}">{{ $resetUrl }}</a>
            </div>
            
            <p class="message" style="margin-top: 30px; font-size: 14px; color: #6b7280;">
                If you have any questions or concerns, please contact the alumni office immediately.
            </p>
        </div>
        
        <div class="footer">
            <strong>AAMUSTED Alumni Association</strong>
            <p>Akenten Appiah-Menka University of Skills Training and Entrepreneurial Development</p>
            <p>P.O Box 1277, Kumasi, Ghana | P.O Box 40, Mampong-Ashanti</p>
            <p>Email: alumni@aamusted.edu.gh | Phone: +233 (0)20 511 1906</p>
            <p style="margin-top: 15px;">© {{ date('Y') }} AAMUSTED Alumni Association. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
