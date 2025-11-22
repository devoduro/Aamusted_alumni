<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to AAMUSTED Alumni Association</title>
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
            max-width: 650px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);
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
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,106.7C1248,96,1344,96,1392,96L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
            opacity: 0.3;
        }
        .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: white;
            border-radius: 50%;
            padding: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .header h1 {
            margin: 0;
            font-size: 32px;
            position: relative;
            z-index: 1;
        }
        .header p {
            margin: 10px 0 0;
            font-size: 16px;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }
        .welcome-icon {
            font-size: 72px;
            margin-bottom: 15px;
        }
        .content {
            padding: 40px 35px;
        }
        .greeting {
            font-size: 24px;
            color: #9E1C60;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .success-badge {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            display: inline-block;
            font-weight: bold;
            margin: 15px 0;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
        }
        .info-box {
            background: linear-gradient(135deg, #fef3f4 0%, #fce7e9 100%);
            border-left: 5px solid #9E1C60;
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
            font-weight: bold;
            color: #9E1C60;
            min-width: 160px;
        }
        .info-value {
            color: #333;
        }
        .features-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 25px 0;
        }
        .feature-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #F5AD18;
            transition: transform 0.3s;
        }
        .feature-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }
        .feature-title {
            font-weight: bold;
            color: #9E1C60;
            margin-bottom: 5px;
        }
        .cta-button {
            display: inline-block;
            padding: 15px 35px;
            background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
            margin: 20px 0;
            box-shadow: 0 6px 15px rgba(158, 28, 96, 0.3);
            transition: transform 0.3s;
        }
        .quote-box {
            background: linear-gradient(135deg, #fff7ed 0%, #fed7aa 100%);
            border-left: 5px solid #F5AD18;
            padding: 20px;
            margin: 25px 0;
            border-radius: 8px;
            font-style: italic;
            color: #92400e;
        }
        .footer {
            background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .footer-links {
            margin: 15px 0;
        }
        .footer-link {
            color: #F5AD18;
            text-decoration: none;
            margin: 0 10px;
        }
        .social-icons {
            margin: 20px 0;
        }
        .social-icon {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(245, 173, 24, 0.2);
            border-radius: 50%;
            margin: 0 5px;
            line-height: 40px;
            color: #F5AD18;
            text-decoration: none;
        }
        @media (max-width: 600px) {
            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="welcome-icon">🎓</div>
            <h1>Welcome to AAMUSTED Alumni Connect!</h1>
            <p>Your journey as an official alumnus begins here</p>
        </div>
        
        <div class="content">
            <div class="greeting">Hello {{ $member->first_name }}! 👋</div>
            
            <div class="success-badge">✓ ACCOUNT ACTIVATED</div>
            
            <p style="font-size: 16px; line-height: 1.8;">
                Congratulations! You have successfully completed your first login and joined the <strong>AAMUSTED Alumni Association</strong>. We are thrilled to have you as part of our growing network of distinguished alumni!
            </p>
            
            <div class="info-box">
                <h3 style="margin-top: 0; color: #9E1C60;">📋 Your Alumni Profile</h3>
                <div class="info-row">
                    <span class="info-label">👤 Full Name:</span>
                    <span class="info-value">{{ $member->first_name }} {{ $member->middle_name }} {{ $member->last_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">🆔 Member ID:</span>
                    <span class="info-value"><strong>{{ $member->member_id }}</strong></span>
                </div>
                <div class="info-row">
                    <span class="info-label">🎓 Student ID:</span>
                    <span class="info-value">{{ $member->student_id }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">📅 Graduation Year:</span>
                    <span class="info-value">{{ $member->graduation_year }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">📧 Email:</span>
                    <span class="info-value">{{ $member->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">✅ Status:</span>
                    <span class="info-value" style="color: #10b981; font-weight: bold;">Active Member</span>
                </div>
            </div>
            
            <h3 style="color: #9E1C60; margin-top: 30px;">🌟 What You Can Do Now:</h3>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <div class="feature-title">Connect</div>
                    <p style="margin: 5px 0; font-size: 14px; color: #666;">Network with fellow alumni and expand your professional circle</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">💼</div>
                    <div class="feature-title">Job Board</div>
                    <p style="margin: 5px 0; font-size: 14px; color: #666;">Access exclusive job opportunities and career resources</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">📅</div>
                    <div class="feature-title">Events</div>
                    <p style="margin: 5px 0; font-size: 14px; color: #666;">Stay updated on reunions, workshops, and networking events</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">🤝</div>
                    <div class="feature-title">Mentorship</div>
                    <p style="margin: 5px 0; font-size: 14px; color: #666;">Mentor students or get guidance from experienced alumni</p>
                </div>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/dashboard') }}" class="cta-button">
                    🚀 Explore Your Dashboard
                </a>
            </div>
            
            <div class="quote-box">
                <strong>💡 Quick Tip:</strong> Complete your profile to unlock all features! Add your current position, employer, skills, and professional interests to maximize your networking potential.
            </div>
            
            <div style="background: #e0f2fe; border-left: 4px solid #0284c7; padding: 20px; border-radius: 8px; margin: 25px 0;">
                <h4 style="margin-top: 0; color: #0c4a6e;">📞 Need Help?</h4>
                <p style="margin: 5px 0; color: #075985;">
                    Our alumni support team is here to assist you! If you have any questions or need assistance navigating the portal, don't hesitate to reach out.
                </p>
            </div>
            
            <p style="font-size: 16px; line-height: 1.8; margin-top: 30px;">
                Thank you for being part of the AAMUSTED family. Together, we're building a stronger, more connected alumni community!
            </p>
            
            <p style="margin-top: 25px;">
                <strong>Warm regards,</strong><br>
                <span style="color: #9E1C60; font-weight: bold;">AAMUSTED Alumni Association</span><br>
                <span style="font-size: 14px; color: #666;">Akenten Appiah-Menka University of Skills Training and Entrepreneurial Development</span>
            </p>
        </div>
        
        <div class="footer">
            <p style="font-size: 18px; font-weight: bold; margin-bottom: 10px;">🎓 AAMUSTED Alumni Association</p>
            <p style="font-size: 14px; opacity: 0.9;">Building Bridges, Creating Opportunities</p>
            
            <div class="social-icons">
                <a href="#" class="social-icon">📘</a>
                <a href="#" class="social-icon">🐦</a>
                <a href="#" class="social-icon">💼</a>
                <a href="#" class="social-icon">📸</a>
            </div>
            
            <div class="footer-links">
                <a href="{{ url('/') }}" class="footer-link">Home</a>
                <a href="{{ url('/members') }}" class="footer-link">Alumni Directory</a>
                <a href="{{ url('/events') }}" class="footer-link">Events</a>
                <a href="{{ url('/jobs') }}" class="footer-link">Jobs</a>
            </div>
            
            <p style="font-size: 12px; opacity: 0.7; margin-top: 20px;">
                This is an automated message. Please do not reply to this email.<br>
                © {{ date('Y') }} AAMUSTED Alumni Association. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
