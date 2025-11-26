# Password Reset Setup Guide

## Overview
The forgot password functionality has been enhanced with AAMUSTED branding and supports both email and SMS notifications (SMS requires additional configuration).

## Features Implemented

### 1. **AAMUSTED Branded UI**
- Modern gradient background with AAMUSTED colors (#9E1C60 maroon and #F5AD18 gold)
- Floating animations and glass-morphism effects
- AAMUSTED logo integration
- Responsive design for all devices

### 2. **Dual User Support**
- Handles both `User` (admin/staff) and `Member` (alumni) models
- Automatically detects which table the email belongs to
- Uses appropriate password broker for each user type

### 3. **Email Notifications**
- Custom branded email template with AAMUSTED colors and logo
- Professional HTML email with reset link
- Security information and expiration notice (60 minutes)
- Alternative text link for email clients that don't support buttons

### 4. **SMS Support (Ready for Integration)**
- Notification class prepared for SMS
- Requires SMS service configuration (see below)

## Email Configuration

### Step 1: Configure Mail Settings in `.env`

Add or update these settings in your `.env` file:

```env
# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=alumni@aamusted.edu.gh
MAIL_FROM_NAME="AAMUSTED Alumni Association"
```

### Step 2: For Gmail Users

1. Enable 2-Factor Authentication on your Google account
2. Generate an App Password:
   - Go to Google Account Settings
   - Security → 2-Step Verification → App passwords
   - Generate a new app password for "Mail"
   - Use this password in `MAIL_PASSWORD`

### Step 3: For Other Email Providers

**Mailgun:**
```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=your-domain.com
MAILGUN_SECRET=your-mailgun-api-key
```

**SendGrid:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=your-sendgrid-api-key
```

**AWS SES:**
```env
MAIL_MAILER=ses
AWS_ACCESS_KEY_ID=your-access-key
AWS_SECRET_ACCESS_KEY=your-secret-key
AWS_DEFAULT_REGION=us-east-1
```

## SMS Configuration (Optional)

To enable SMS notifications, you'll need to integrate an SMS service:

### Option 1: Twilio

1. Install Twilio SDK:
```bash
composer require twilio/sdk
```

2. Add to `.env`:
```env
TWILIO_SID=your-twilio-sid
TWILIO_TOKEN=your-twilio-token
TWILIO_FROM=+1234567890
```

3. Uncomment SMS channel in `app/Notifications/ResetPasswordNotification.php` line 44

### Option 2: African SMS Providers (Recommended for Ghana)

**Hubtel:**
```env
HUBTEL_CLIENT_ID=your-client-id
HUBTEL_CLIENT_SECRET=your-client-secret
HUBTEL_FROM=AAMUSTED
```

**SMSGH/Hubtel or Arkesel:**
- Similar configuration required
- Create custom SMS channel in Laravel

## Testing the Password Reset

### 1. Test Email Locally (Development)

Use Mailtrap for testing without sending real emails:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
```

### 2. Test the Flow

1. Visit: `http://127.0.0.1:8000/password/reset`
2. Enter a valid email address (from either `users` or `members` table)
3. Check your email inbox for the reset link
4. Click the link and set a new password
5. Login with the new password

### 3. Verify Database

Check that `password_reset_tokens` table has entries:
```sql
SELECT * FROM password_reset_tokens WHERE email = 'test@example.com';
```

## Troubleshooting

### Email Not Sending

1. **Check mail configuration:**
```bash
php artisan config:clear
php artisan cache:clear
```

2. **Test mail connection:**
```bash
php artisan tinker
Mail::raw('Test email', function($message) {
    $message->to('test@example.com')->subject('Test');
});
```

3. **Check logs:**
```bash
tail -f storage/logs/laravel.log
```

### Common Issues

**"Connection refused"**
- Check MAIL_HOST and MAIL_PORT
- Verify firewall settings
- Ensure SMTP service is running

**"Authentication failed"**
- Verify MAIL_USERNAME and MAIL_PASSWORD
- For Gmail, use App Password, not regular password
- Check if 2FA is enabled

**"Email not found"**
- Verify email exists in either `users` or `members` table
- Check for typos in email address

## Files Modified/Created

### Created Files:
1. `app/Notifications/ResetPasswordNotification.php` - Custom notification with email/SMS support
2. `resources/views/emails/password-reset-link.blade.php` - Branded email template
3. `PASSWORD_RESET_SETUP.md` - This documentation

### Modified Files:
1. `resources/views/auth/passwords/email.blade.php` - Forgot password form with AAMUSTED branding
2. `resources/views/auth/passwords/reset.blade.php` - Reset password form with AAMUSTED branding
3. `app/Http/Controllers/Auth/ForgotPasswordController.php` - Handles both User and Member models
4. `app/Http/Controllers/Auth/ResetPasswordController.php` - Handles both User and Member models
5. `app/Models/User.php` - Added custom notification method
6. `app/Models/Member.php` - Added custom notification method

## Security Features

- Password reset tokens expire after 60 minutes
- Tokens are hashed in the database
- Rate limiting prevents abuse (60 seconds between requests)
- CSRF protection on all forms
- Password must be at least 8 characters
- Password confirmation required

## Next Steps

1. Configure email settings in `.env`
2. Test the password reset flow
3. (Optional) Configure SMS service
4. Update email content if needed
5. Monitor logs for any issues

## Support

For issues or questions:
- Check Laravel logs: `storage/logs/laravel.log`
- Review email queue: `php artisan queue:work` (if using queues)
- Contact system administrator

---

**Last Updated:** November 2024
**Version:** 1.0
