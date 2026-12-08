<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Registration Successful</title>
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
            box-shadow: 0 10px 30px rgba(158, 28, 96, 0.15);
        }
        .header {
            background: linear-gradient(135deg, #9E1C60 0%, #F5AD18 100%);
            color: white;
            padding: 50px 30px;
            text-align: center;
            position: relative;
        }
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,106.7C1248,96,1344,96,1392,96L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
            opacity: 0.3;
        }
        .header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }
        .welcome-icon {
            font-size: 72px;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 24px;
            color: #9E1C60;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .info-box {
            background: linear-gradient(135deg, rgba(158, 28, 96, 0.05) 0%, rgba(245, 173, 24, 0.05) 100%);
            border-left: 4px solid #9E1C60;
            padding: 25px;
            margin: 25px 0;
            border-radius: 8px;
        }
        .info-box h3 {
            margin-top: 0;
            color: #9E1C60;
            font-size: 18px;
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
        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            background: #FEF3C7;
            color: #92400E;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }
        .highlight-box {
            background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
        }
        .highlight-box h3 {
            margin-top: 0;
            font-size: 20px;
        }
        .highlight-box ul {
            margin: 15px 0;
            padding-left: 20px;
        }
        .highlight-box li {
            margin: 10px 0;
        }
        .cta-button {
            display: inline-block;
            padding: 14px 32px;
            background: #F5AD18;
            color: #333;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin: 20px 0;
            transition: all 0.3s;
        }
        .alert-box {
            background: #FEF3C7;
            border-left: 4px solid #F59E0B;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
        }
        .alert-box p {
            margin: 0;
            color: #92400E;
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
        .social-links {
            margin: 15px 0;
        }
        .social-links a {
            display: inline-block;
            margin: 0 8px;
            color: #9E1C60;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="welcome-icon">🎓</div>
            <h1>Registration Successful!</h1>
            <p style="margin: 10px 0 0 0; font-size: 16px; position: relative; z-index: 1;">Welcome to the USTED Alumni Network</p>
        </div>
        
        <div class="content">
            <div class="greeting">Dear {{ $alumni->first_name }} {{ $alumni->last_name }},</div>
            
            <p style="font-size: 16px; line-height: 1.8;">
                Congratulations! 🎉 Your registration with the <strong>USTED Old Students Association</strong> has been successfully submitted. We're thrilled to have you join our growing network of distinguished alumni!
            </p>
            
            <div class="info-box">
                <h3>📋 Your Registration Details</h3>
                <div class="info-row">
                    <span class="info-label">Status:</span>
                    <span class="status-badge">⏳ Pending Verification</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Full Name:</span>
                    <span class="info-value">{{ $alumni->first_name }} {{ $alumni->last_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Student ID:</span>
                    <span class="info-value">{{ $alumni->student_id }}</span>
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
                    <span class="info-label">Registration Date:</span>
                    <span class="info-value">{{ now()->format('F d, Y') }}</span>
                </div>
            </div>
            
            @if(!empty($payUrl))
            <div style="background:#fff7e0;border:2px solid #F5AD18;border-radius:10px;padding:22px;margin:25px 0;text-align:center;">
                <h3 style="margin:0 0 8px;color:#9E1C60;">⚡ Activate your account</h3>
                <p style="margin:0 0 16px;font-size:15px;">Pay the annual dues of <strong>GH₵{{ number_format((float) ($fee ?? 50), 2) }}</strong> with Mobile Money to activate your membership.</p>
                <a href="{{ $payUrl }}" style="display:inline-block;background:#9E1C60;color:#fff;text-decoration:none;font-weight:bold;padding:14px 28px;border-radius:8px;">Pay GH₵{{ number_format((float) ($fee ?? 50), 0) }} &amp; activate</a>
            </div>
            @endif

            <div class="highlight-box">
                <h3>🚀 What Happens Next?</h3>
                <ul>
                    <li><strong>Verification:</strong> Our admin team will verify your details within 2-3 business days</li>
                    <li><strong>Email Notification:</strong> You'll receive a confirmation email once your account is approved</li>
                    <li><strong>Profile Access:</strong> After approval, you can log in and complete your profile</li>
                    <li><strong>Digital ID Card:</strong> Download your official USTED Alumni digital ID card</li>
                    <li><strong>Network Access:</strong> Connect with fellow alumni, access job opportunities, and join mentorship programs</li>
                </ul>
            </div>
            
            <div class="alert-box">
                <p>
                    <strong>⚠️ Important:</strong> Please check your email regularly (including spam folder) for updates on your membership verification. If you don't hear from us within 3 business days, please contact the alumni office.
                </p>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/alumni') }}" class="cta-button">
                    🔍 Explore Alumni Directory
                </a>
            </div>
            
            <div style="background: linear-gradient(135deg, rgba(245, 173, 24, 0.1) 0%, rgba(158, 28, 96, 0.1) 100%); padding: 20px; border-radius: 8px; margin: 25px 0;">
                <h3 style="color: #9E1C60; margin-top: 0;">🌟 Benefits of Membership</h3>
                <ul style="color: #666; line-height: 1.8;">
                    <li>Access to exclusive alumni events and networking opportunities</li>
                    <li>Job board with opportunities from fellow alumni and partners</li>
                    <li>Mentorship programs connecting you with industry leaders</li>
                    <li>Stay updated with university news and developments</li>
                    <li>Give back through volunteer and fundraising initiatives</li>
                </ul>
            </div>
            
            <p style="font-size: 16px; line-height: 1.8;">
                If you have any questions about your registration or the alumni network, please don't hesitate to reach out to us at <a href="mailto:alumni@USTED.edu.gh" style="color: #9E1C60; text-decoration: none; font-weight: 600;">alumni@USTED.edu.gh</a>
            </p>
            
            <p style="font-size: 16px; font-weight: 600; color: #9E1C60;">
                Welcome to the USTED Alumni family! 🎓
            </p>
        </div>
        
        <div class="footer">
            <div class="footer-logo">🎓 USTED Alumni Association</div>
            <p><strong>Akenten Appiah-Menka University of Skills Training and Entrepreneurial Development</strong></p>
            <p style="margin: 10px 0;">Connect. Grow. Make a Difference.</p>
            <div class="social-links">
                <a href="#">📘 Facebook</a> | 
                <a href="#">🐦 Twitter</a> | 
                <a href="#">💼 LinkedIn</a> | 
                <a href="#">📸 Instagram</a>
            </div>
            <p style="font-size: 12px; color: #999; margin-top: 15px;">
                © {{ date('Y') }} USTED Alumni Association. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
