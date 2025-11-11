<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt - AAMUSTED Alumni</title>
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
        }
        .header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 700;
        }
        .receipt-icon {
            font-size: 72px;
            margin-bottom: 15px;
        }
        .content {
            padding: 40px 30px;
        }
        .receipt-box {
            background: #F8F9FA;
            border: 3px solid #228B22;
            padding: 30px;
            margin: 25px 0;
            border-radius: 12px;
        }
        .receipt-header {
            text-align: center;
            border-bottom: 3px solid #228B22;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        .receipt-number {
            font-size: 28px;
            font-weight: bold;
            color: #228B22;
            margin-bottom: 5px;
        }
        .receipt-date {
            font-size: 14px;
            color: #666;
        }
        .receipt-row {
            display: flex;
            justify-content: space-between;
            margin: 15px 0;
            padding: 12px 0;
            border-bottom: 1px solid #E5E7EB;
        }
        .receipt-label {
            font-weight: 600;
            color: #666;
        }
        .receipt-value {
            color: #333;
            text-align: right;
            font-weight: 500;
        }
        .amount-box {
            background: linear-gradient(135deg, rgba(34, 139, 34, 0.1) 0%, rgba(50, 205, 50, 0.1) 100%);
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
            text-align: center;
            border: 2px dashed #228B22;
        }
        .amount-label {
            font-size: 16px;
            color: #666;
            margin-bottom: 10px;
            font-weight: 600;
        }
        .amount-value {
            font-size: 42px;
            font-weight: bold;
            color: #228B22;
        }
        .success-badge {
            display: inline-block;
            padding: 8px 20px;
            background: #228B22;
            color: white;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            margin: 10px 0;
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
            <h1>💳 Payment Receipt - AAMUSTED Alumni</h1>
        </div>
        
        <div class="content">
            <h2>Dear {{ $payment->member->first_name }},</h2>
            
            <p>Thank you for your {{ strtolower($payment->payment_type_display) }}. We have received your payment and this email serves as your official receipt.</p>
            
            <div class="receipt-box">
                <div class="receipt-header">
                    <span class="receipt-icon">📝</span>
                    <span class="receipt-number">{{ $payment->receipt_number }}</span>
                    <span class="receipt-date">{{ $payment->payment_date->format('F d, Y') }}</span>
                </div>
                <div class="receipt-row">
                    <span class="receipt-label">Payment Reference:</span>
                    <span class="receipt-value">{{ $payment->payment_reference }}</span>
                </div>
                <div class="receipt-row">
                    <span class="receipt-label">Payment Type:</span>
                    <span class="receipt-value">{{ $payment->payment_type_display }}</span>
                </div>
                <div class="receipt-row">
                    <span class="receipt-label">Payment Method:</span>
                    <span class="receipt-value">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span>
                </div>
                <div class="receipt-row">
                    <span class="receipt-label">Payment Date:</span>
                    <span class="receipt-value">{{ $payment->payment_date->format('F d, Y') }}</span>
                </div>
                <div class="receipt-row">
                    <span class="receipt-label">Member ID:</span>
                    <span class="receipt-value">{{ $payment->member->member_id }}</span>
                </div>
                <div class="receipt-row">
                    <span class="receipt-label">Member Name:</span>
                    <span class="receipt-value">{{ $payment->member->full_name }}</span>
                </div>
            </div>
            
            <div class="amount">
                Amount: GHS {{ number_format($payment->amount, 2) }}
            </div>
            
            @if($payment->description)
            <div style="margin: 20px 0;">
                <p style="margin: 5px 0;"><strong>Description:</strong></p>
                <p style="margin: 5px 0; color: #666;">{{ $payment->description }}</p>
            </div>
            @endif
            
            <div class="thank-you">
                <p style="margin: 0; font-size: 18px; color: #2563eb;"><strong>Thank you for your faithful giving!</strong></p>
                <p style="margin: 10px 0 0 0; font-size: 14px; color: #666;">
                    "Each of you should give what you have decided in your heart to give, not reluctantly or under compulsion, for God loves a cheerful giver." - 2 Corinthians 9:7
                </p>
            </div>
            
            <p style="font-size: 14px; color: #666; margin-top: 20px;">
                If you have any questions about this payment, please contact our finance department.
            </p>
        </div>
        
        <div class="footer">
            <p><strong>{{ $organizationName }}</strong></p>
            <p style="font-size: 12px; color: #999;">
                This is an automated receipt. Please keep this for your records.
            </p>
        </div>
    </div>
</body>
</html>
