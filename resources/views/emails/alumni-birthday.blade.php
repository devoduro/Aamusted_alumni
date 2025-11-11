<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Birthday from AAMUSTED Alumni!</title>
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
            box-shadow: 0 10px 30px rgba(245, 173, 24, 0.2);
        }
        .header {
            background: linear-gradient(135deg, #F5AD18 0%, #FFC107 100%);
            color: white;
            padding: 50px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .header::before {
            content: '🎉🎈🎊🎁🎂';
            position: absolute;
            top: 10px;
            left: 0;
            right: 0;
            font-size: 40px;
            opacity: 0.2;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .header h1 {
            margin: 0;
            font-size: 36px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }
        .birthday-icon {
            font-size: 80px;
            margin-bottom: 15px;
            animation: bounce 2s ease-in-out infinite;
            position: relative;
            z-index: 1;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(-5deg); }
            75% { transform: translateY(-10px) rotate(5deg); }
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 28px;
            color: #F5AD18;
            font-weight: 700;
            margin-bottom: 20px;
            text-align: center;
        }
        .birthday-card {
            background: linear-gradient(135deg, rgba(245, 173, 24, 0.1) 0%, rgba(255, 193, 7, 0.1) 100%);
            border: 3px solid #F5AD18;
            padding: 30px;
            margin: 25px 0;
            border-radius: 16px;
            text-align: center;
        }
        .birthday-message {
            font-size: 18px;
            line-height: 1.8;
            color: #666;
            margin: 20px 0;
        }
        .age-badge {
            display: inline-block;
            padding: 15px 30px;
            background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);
            color: white;
            border-radius: 50px;
            font-weight: 700;
            font-size: 24px;
            margin: 20px 0;
            box-shadow: 0 4px 15px rgba(158, 28, 96, 0.3);
        }
        .celebration-box {
            background: linear-gradient(135deg, #9E1C60 0%, #811844 100%);
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin: 25px 0;
        }
        .celebration-box h3 {
            margin-top: 0;
            font-size: 22px;
        }
        .gift-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 25px 0;
        }
        .gift-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            border: 2px solid #F5AD18;
        }
        .gift-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }
        .gift-title {
            font-weight: 600;
            color: #9E1C60;
            margin-bottom: 5px;
        }
        .gift-desc {
            font-size: 13px;
            color: #666;
        }
        .cta-button {
            display: inline-block;
            padding: 16px 40px;
            background: linear-gradient(135deg, #F5AD18 0%, #FFC107 100%);
            color: #333;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            margin: 20px 0;
            box-shadow: 0 4px 15px rgba(245, 173, 24, 0.4);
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
        .confetti {
            font-size: 30px;
            opacity: 0.6;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="birthday-icon">🎂</div>
            <h1>Happy Birthday!</h1>
            <p style="margin: 10px 0 0 0; font-size: 18px; position: relative; z-index: 1;">
                <span class="confetti">🎊</span> Celebrating You Today! <span class="confetti">🎊</span>
            </p>
        </div>
        
        <div class="content">
            <div class="greeting">
                🎉 Happy Birthday, {{ $alumni->first_name }}! 🎉
            </div>
            
            <div class="birthday-card">
                <p style="font-size: 20px; margin: 0; color: #333; font-weight: 600;">
                    🎈 Wishing you a fantastic birthday filled with joy, laughter, and wonderful memories! 🎈
                </p>
            </div>
            
            <div class="birthday-message">
                <p>
                    On behalf of the entire <strong>AAMUSTED Alumni Association</strong>, we want to celebrate this special day with you! 
                    You are a valued member of our alumni family, and we're grateful to have you as part of our community.
                </p>
                
                @if(isset($alumni->date_of_birth))
                    @php
                        $age = \Carbon\Carbon::parse($alumni->date_of_birth)->age;
                    @endphp
                    <div style="text-align: center; margin: 30px 0;">
                        <div class="age-badge">
                            🎂 {{ $age }} Years Young! 🎂
                        </div>
                    </div>
                @endif
                
                <p>
                    May this year bring you success in all your endeavors, good health, prosperity, and countless reasons to smile. 
                    Keep shining and making us proud!
                </p>
            </div>
            
            <div class="celebration-box">
                <h3>🎁 Your Birthday Wishes from AAMUSTED</h3>
                <ul style="margin: 15px 0; padding-left: 20px; line-height: 2;">
                    <li>May your career continue to flourish and reach new heights</li>
                    <li>May you find joy in every moment and peace in every challenge</li>
                    <li>May your connections with fellow alumni grow stronger</li>
                    <li>May you continue to inspire and make a positive impact</li>
                    <li>May all your dreams and aspirations come true this year</li>
                </ul>
            </div>
            
            <div class="gift-grid">
                <div class="gift-card">
                    <div class="gift-icon">🎓</div>
                    <div class="gift-title">Alumni Network</div>
                    <div class="gift-desc">Connect with {{ $totalAlumni ?? '1000+' }} fellow graduates</div>
                </div>
                <div class="gift-card">
                    <div class="gift-icon">💼</div>
                    <div class="gift-title">Career Growth</div>
                    <div class="gift-desc">Explore exclusive opportunities</div>
                </div>
                <div class="gift-card">
                    <div class="gift-icon">🤝</div>
                    <div class="gift-title">Mentorship</div>
                    <div class="gift-desc">Share your wisdom or learn from others</div>
                </div>
                <div class="gift-card">
                    <div class="gift-icon">📅</div>
                    <div class="gift-title">Events</div>
                    <div class="gift-desc">Join upcoming alumni gatherings</div>
                </div>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/dashboard') }}" class="cta-button">
                    🎊 Visit Your Alumni Dashboard
                </a>
            </div>
            
            <div style="background: linear-gradient(135deg, rgba(245, 173, 24, 0.1) 0%, rgba(255, 193, 7, 0.1) 100%); padding: 25px; border-radius: 12px; margin: 25px 0; border: 2px dashed #F5AD18;">
                <p style="margin: 0; text-align: center; font-size: 18px; color: #666; font-style: italic;">
                    "Count your age by friends, not years. Count your life by smiles, not tears."
                </p>
                <p style="margin: 10px 0 0 0; text-align: center; font-size: 14px; color: #999;">
                    - John Lennon
                </p>
            </div>
            
            <p style="font-size: 16px; line-height: 1.8; text-align: center;">
                Once again, <strong style="color: #F5AD18;">Happy Birthday</strong>! 🎂🎉<br>
                May this year be your best one yet!
            </p>
            
            <p style="font-size: 18px; font-weight: 700; color: #9E1C60; text-align: center; margin-top: 30px;">
                With warm wishes,<br>
                The AAMUSTED Alumni Family 🎓❤️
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
