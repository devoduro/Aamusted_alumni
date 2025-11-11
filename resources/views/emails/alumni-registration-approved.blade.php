<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Registration Approved</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(34, 139, 34, 0.15);
        }
        .header {
            background: linear-gradient(135deg, #228B22 0%, #32CD32 100%);
            color: white;
            padding: 50px 30px;
            text-align: center;
            position: relative;
        }
        .header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 700;
        }
        .success-icon {
            font-size: 80px;
            margin-bottom: 15px;
            animation: bounce 1s ease-in-out;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 24px;
            color: #228B22;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .success-box {
            background: linear-gradient(135deg, rgba(34, 139, 34, 0.1) 0%, rgba(50, 205, 50, 0.1) 100%);
            border: 2px solid #228B22;
            padding: 25px;
            margin: 25px 0;
            border-radius: 12px;
            text-align: center;
        }
        .success-box h2 {
            color: #228B22;
            margin: 0 0 10px 0;
            font-size: 28px;
        }
        .info-box {
            background: #F8F9FA;
            border-left: 4px solid #9E1C60;
            padding: 25px;
            margin: 25px 0;
            border-radius: 8px;
        }
        .info-row {
            margin: 12px 0;
            display: flex;
            align-items: center;
        }
        .info-label {
            font-weight: 600;
            color: #666;
            min-width: 140px;
        }
        .info-value {
            color: #333;
        }
        .cta-button {
            display: inline-block;
            padding: 16px 40px;
            background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            margin: 20px 0;
            box-shadow: 0 4px 15px rgba(158, 28, 96, 0.3);
        }
        .feature-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 25px 0;
        }
        .feature-card {
            background: linear-gradient(135deg, rgba(158, 28, 96, 0.05) 0%, rgba(245, 173, 24, 0.05) 100%);
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        .feature-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .feature-title {
            font-weight: 600;
            color: #9E1C60;
            margin-bottom: 5px;
        }
        .feature-desc {
            font-size: 13px;
            color: #666;
        }
        .footer {
            background: linear-gradient(135deg, rgba(158, 28, 96, 0.05) 0%, rgba(245, 173, 24, 0.05) 100%);
            padding: 30px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .footer-logo {
            font-size: 24px;
            font-weight: 700;
            color: #9E1C60;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="success-icon">✅</div>
            <h1>Registration Approved!</h1>
            <p style="margin: 10px 0 0 0; font-size: 16px;">Your account is now active</p>
        </div>
        
        <div class="content">
            <div class="greeting">Congratulations, {{ $alumni->first_name }}! 🎉</div>
            
            <p style="font-size: 16px; line-height: 1.8;">
                We're excited to inform you that your registration with the <strong>AAMUSTED Old Students Association</strong> has been <strong style="color: #228B22;">approved and verified</strong>! You are now an official member of our alumni network.
            </p>
            
            <div class="success-box">
                <h2>🎓 Welcome to the Family!</h2>
                <p style="margin: 10px 0 0 0; font-size: 16px;">You now have full access to all alumni benefits and services</p>
            </div>
            
            <div class="info-box">
                <h3 style="margin-top: 0; color: #9E1C60;">📋 Your Account Details</h3>
                <div class="info-row">
                    <span class="info-label">Member ID:</span>
                    <span class="info-value" style="font-weight: 600; color: #9E1C60;">{{ $alumni->member_id ?? $alumni->id }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Digital ID:</span>
                    <span class="info-value" style="font-weight: 600; color: #228B22;">{{ $alumni->digital_id_number }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Full Name:</span>
                    <span class="info-value">{{ $alumni->first_name }} {{ $alumni->last_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $alumni->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Graduation Year:</span>
                    <span class="info-value">{{ $alumni->graduation_year }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Program:</span>
                    <span class="info-value">{{ $alumni->program }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Approval Date:</span>
                    <span class="info-value">{{ now()->format('F d, Y') }}</span>
                </div>
            </div>
            
            <div style="background: linear-gradient(135deg, rgba(158, 28, 96, 0.1) 0%, rgba(245, 173, 24, 0.1) 100%); border: 2px solid #9E1C60; padding: 25px; margin: 25px 0; border-radius: 12px;">
                <h3 style="margin-top: 0; color: #9E1C60; font-size: 20px;">🔐 Your Login Credentials</h3>
                <p style="margin: 10px 0; font-size: 15px; color: #666;">Use these credentials to access your alumni account:</p>
                <div style="background: white; padding: 20px; border-radius: 8px; margin: 15px 0;">
                    <div class="info-row" style="margin: 15px 0;">
                        <span class="info-label" style="font-size: 16px;">📧 Email/Username:</span>
                        <span class="info-value" style="font-weight: 700; color: #9E1C60; font-size: 16px;">{{ $alumni->email }}</span>
                    </div>
                    <div class="info-row" style="margin: 15px 0;">
                        <span class="info-label" style="font-size: 16px;">🔑 Password:</span>
                        <span class="info-value" style="font-weight: 700; color: #228B22; font-size: 16px;">The password you set during registration</span>
                    </div>
                    <div class="info-row" style="margin: 15px 0;">
                        <span class="info-label" style="font-size: 16px;">🌐 Login URL:</span>
                        <span class="info-value" style="font-weight: 600; color: #0066cc; font-size: 14px;">
                            <a href="{{ url('/login') }}" style="color: #0066cc; text-decoration: none;">{{ url('/login') }}</a>
                        </span>
                    </div>
                </div>
                <p style="margin: 15px 0 0 0; font-size: 13px; color: #666; font-style: italic;">
                    💡 <strong>Tip:</strong> If you forgot your password, you can reset it using the "Forgot Password" link on the login page.
                </p>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/login') }}" class="cta-button">
                    🔐 Login to Your Account
                </a>
            </div>
            
            <div style="background: linear-gradient(135deg, #9E1C60 0%, #811844 100%); color: white; padding: 25px; border-radius: 12px; margin: 25px 0;">
                <h3 style="margin-top: 0; font-size: 20px;">🚀 Get Started with These Features</h3>
                <ul style="margin: 15px 0; padding-left: 20px; line-height: 1.8;">
                    <li><strong>Complete Your Profile:</strong> Add your photo, bio, and professional details</li>
                    <li><strong>Download Digital ID:</strong> Get your official AAMUSTED Alumni ID card</li>
                    <li><strong>Connect with Alumni:</strong> Search and network with fellow graduates</li>
                    <li><strong>Explore Job Board:</strong> Access exclusive job opportunities</li>
                    <li><strong>Join Mentorship:</strong> Become a mentor or find one</li>
                </ul>
            </div>
            
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <div class="feature-title">Network</div>
                    <div class="feature-desc">Connect with {{ $totalAlumni ?? '1000+' }} alumni worldwide</div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💼</div>
                    <div class="feature-title">Career</div>
                    <div class="feature-desc">Access job opportunities and career resources</div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <div class="feature-title">Mentorship</div>
                    <div class="feature-desc">Get guidance from experienced professionals</div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📅</div>
                    <div class="feature-title">Events</div>
                    <div class="feature-desc">Join alumni gatherings and reunions</div>
                </div>
            </div>
            
            <div style="background: #E0F2FE; border-left: 4px solid #0284C7; padding: 20px; border-radius: 8px; margin: 25px 0;">
                <p style="margin: 0; color: #075985;">
                    <strong>💡 Pro Tip:</strong> Make your profile public to increase visibility and networking opportunities. You can update your privacy settings anytime from your dashboard.
                </p>
            </div>
            
            <p style="font-size: 16px; line-height: 1.8;">
                Need help getting started? Contact us at <a href="mailto:alumni@aamusted.edu.gh" style="color: #9E1C60; text-decoration: none; font-weight: 600;">alumni@aamusted.edu.gh</a> or visit our <a href="{{ url('/') }}" style="color: #9E1C60; text-decoration: none; font-weight: 600;">alumni portal</a>.
            </p>
            
            <p style="font-size: 18px; font-weight: 600; color: #228B22; text-align: center; margin-top: 30px;">
                Welcome aboard! Let's make a difference together! 🎓✨
            </p>
        </div>
        
        <div class="footer">
            <div class="footer-logo">🎓 AAMUSTED Alumni Association</div>
            <p><strong>Akenten Appiah-Menka University of Skills Training and Entrepreneurial Development</strong></p>
            <p style="margin: 10px 0;">Connect. Grow. Make a Difference.</p>
            <p style="font-size: 12px; color: #999; margin-top: 15px;">
                © {{ date('Y') }} AAMUSTED Alumni Association. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
