# Password Reset Troubleshooting Guide

## Common Error: "Error at http://127.0.0.1:8000/password/reset after entering new password"

### Understanding the Password Reset Flow

The password reset process has **TWO steps**:

1. **Request Reset Link** (`/password/reset` - GET)
   - User enters their email
   - System sends email with reset link
   
2. **Reset Password** (`/password/reset/{token}` - GET, then POST to `/password/reset`)
   - User clicks link in email
   - User enters new password
   - System updates password

### Common Issues and Solutions

#### Issue 1: Going Directly to `/password/reset`

**Problem:** You're visiting `http://127.0.0.1:8000/password/reset` directly without a token.

**Solution:** You must follow the complete flow:
1. Go to `http://127.0.0.1:8000/password/reset`
2. Enter your email
3. Check your email inbox
4. Click the link in the email (it will look like: `http://127.0.0.1:8000/password/reset/TOKEN?email=xxx`)
5. Enter your new password

#### Issue 2: Email Not Configured

**Problem:** Email is not being sent because mail settings are not configured.

**Solution:** Configure mail in `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=alumni@aamusted.edu.gh
MAIL_FROM_NAME="AAMUSTED Alumni"
```

Then clear config:
```bash
php artisan config:clear
php artisan cache:clear
```

#### Issue 3: Token Expired or Invalid

**Problem:** The reset link is older than 60 minutes or has already been used.

**Solution:** Request a new password reset link.

#### Issue 4: Password Confirmation Mismatch

**Problem:** The "New Password" and "Confirm New Password" fields don't match.

**Solution:** Make sure both password fields have the exact same value.

#### Issue 5: Password Too Short

**Problem:** Password is less than 8 characters.

**Solution:** Use a password with at least 8 characters.

## Testing Without Email (For Development)

If you want to test without configuring email, you can use Mailtrap:

1. Sign up at https://mailtrap.io (free)
2. Get your credentials
3. Update `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
```

4. Request password reset
5. Check Mailtrap inbox for the email
6. Copy the reset URL and paste in browser

## Checking Logs

If you're still getting errors, check the Laravel log:

```bash
tail -f storage/logs/laravel.log
```

Or on Windows:
```bash
type storage\logs\laravel.log
```

## Manual Password Reset (Emergency)

If you need to reset a password manually:

```bash
php artisan tinker
```

Then run:
```php
// For Member (Alumni)
$member = App\Models\Member::where('email', 'user@example.com')->first();
$member->password = Hash::make('newpassword123');
$member->save();

// For User (Admin/Staff)
$user = App\Models\User::where('email', 'admin@example.com')->first();
$user->password = Hash::make('newpassword123');
$user->save();
```

## Verifying Database Tables

Make sure these tables exist:

```bash
php artisan tinker
```

```php
// Check if password_reset_tokens table exists
DB::select("SHOW TABLES LIKE 'password_reset_tokens'");

// Check if there are any reset tokens
DB::table('password_reset_tokens')->get();
```

## Common Error Messages and Solutions

### "Password reset token is missing"
- You're trying to reset without clicking the email link
- Follow the complete flow starting from `/password/reset`

### "This password reset token is invalid"
- Token has expired (older than 60 minutes)
- Token has already been used
- Request a new reset link

### "We can't find a user with that email address"
- Email doesn't exist in database
- Check for typos
- Verify the email is registered

### "Password confirmation does not match"
- The two password fields have different values
- Re-type both passwords carefully

### "The given data was invalid"
- Check all form fields are filled
- Ensure password is at least 8 characters
- Verify email format is correct

## Testing Checklist

- [ ] Email is configured in `.env`
- [ ] Config cache is cleared (`php artisan config:clear`)
- [ ] Database connection is working
- [ ] `password_reset_tokens` table exists
- [ ] User/Member email exists in database
- [ ] Following complete flow (not going directly to reset page)
- [ ] Using link from email (with token and email parameters)
- [ ] Password is at least 8 characters
- [ ] Both password fields match

## Still Having Issues?

1. Check `storage/logs/laravel.log` for detailed error messages
2. Verify your database connection
3. Make sure you're using the link from the email
4. Try with a different browser or incognito mode
5. Clear browser cache and cookies

## Quick Test Command

Run this to test if the system can find your email:

```bash
php artisan tinker
```

```php
// Test Member
App\Models\Member::where('email', 'your-email@example.com')->exists();

// Test User
App\Models\User::where('email', 'your-email@example.com')->exists();
```

If this returns `false`, the email is not in the database.
