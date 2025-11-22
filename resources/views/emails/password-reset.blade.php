<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9fafb;
            padding: 30px;
            border: 1px solid #e5e7eb;
        }
        .password-box {
            background: white;
            border: 2px dashed #667eea;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
            border-radius: 8px;
        }
        .password {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            letter-spacing: 2px;
            font-family: 'Courier New', monospace;
        }
        .warning {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .footer {
            background: #1f2937;
            color: #9ca3af;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            border-radius: 0 0 10px 10px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔐 Password Reset</h1>
        <p>AAMUSTED Alumni Association</p>
    </div>
    
    <div class="content">
        <p>Hello <strong>{{ $member->full_name }}</strong>,</p>
        
        <p>Your password for the AAMUSTED Alumni Connect portal has been reset by an administrator.</p>
        
        <div class="password-box">
            <p style="margin: 0; color: #6b7280; font-size: 14px;">Your New Password</p>
            <p class="password">{{ $newPassword }}</p>
        </div>
        
        <div class="warning">
            <strong>⚠️ Important Security Notice:</strong>
            <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                <li>Please change this password immediately after logging in</li>
                <li>Do not share this password with anyone</li>
                <li>Use a strong, unique password</li>
                <li>This email contains sensitive information - please delete it after changing your password</li>
            </ul>
        </div>
        
        <div style="text-align: center;">
            <a href="{{ url('/login') }}" class="btn">Login to Your Account</a>
        </div>
        
        <p><strong>Your Account Details:</strong></p>
        <ul>
            <li><strong>Member ID:</strong> {{ $member->member_id }}</li>
            <li><strong>Email:</strong> {{ $member->email }}</li>
            @if($member->student_id)
            <li><strong>Student ID:</strong> {{ $member->student_id }}</li>
            @endif
        </ul>
        
        <p style="margin-top: 30px; color: #6b7280; font-size: 14px;">
            If you did not request this password reset or have any concerns, please contact the alumni office immediately.
        </p>
    </div>
    
    <div class="footer">
        <p><strong>AAMUSTED Alumni Association</strong></p>
        <p>Akenten Appiah-Menka University of Skills Training and Entrepreneurial Development</p>
        <p>P.O Box 1277, Kumasi, Ghana | P.O Box 40, Mampong-Ashanti</p>
        <p>Email: alumni@aamusted.edu.gh | Phone: +233 (0)20 511 1906</p>
        <p style="margin-top: 15px;">© {{ date('Y') }} AAMUSTED Alumni Association. All rights reserved.</p>
    </div>
</body>
</html>
