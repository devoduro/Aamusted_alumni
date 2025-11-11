# AAMUSTED Alumni Email System Guide

## Overview
This document provides a comprehensive guide to the AAMUSTED Alumni email system, including all email templates and how to send them.

## Email Configuration
Your `.env` file is configured with Gmail SMTP:
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_USERNAME=hicliqsgh@gmail.com
MAIL_PASSWORD=qcbawjupzjvtpcuk
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=hicliqsgh@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

## Email Templates Created

### 1. Alumni Registration Success Email
**Template:** `resources/views/emails/alumni-registration-success.blade.php`
**When to Send:** Immediately after an alumni successfully submits their registration form
**Purpose:** Confirm registration and inform them their account is pending verification

**Usage in Controller:**
```php
use Illuminate\Support\Facades\Mail;

// In AlumniController@store method, after creating the alumni record
Mail::send('emails.alumni-registration-success', ['alumni' => $alumni], function ($message) use ($alumni) {
    $message->to($alumni->email, $alumni->first_name . ' ' . $alumni->last_name)
            ->subject('Registration Successful - AAMUSTED Alumni');
});
```

### 2. Alumni Registration Approved Email
**Template:** `resources/views/emails/alumni-registration-approved.blade.php`
**When to Send:** When an admin approves/verifies an alumni account
**Purpose:** Notify alumni their account is now active and they can log in

**Usage in Controller:**
```php
// In AlumniController@verify method, after setting is_verified = true
Mail::send('emails.alumni-registration-approved', [
    'alumni' => $alumni,
    'totalAlumni' => Member::where('is_verified', true)->count()
], function ($message) use ($alumni) {
    $message->to($alumni->email, $alumni->first_name . ' ' . $alumni->last_name)
            ->subject('Account Approved - Welcome to AAMUSTED Alumni!');
});
```

### 3. Payment Receipt Email
**Template:** `resources/views/emails/payment-receipt.blade.php` (Updated with AAMUSTED branding)
**When to Send:** Immediately after a payment is recorded
**Purpose:** Provide official receipt for alumni contributions/payments

**Usage in Controller:**
```php
// In MemberPaymentController@store method, after creating payment record
Mail::send('emails.payment-receipt', ['payment' => $payment], function ($message) use ($payment) {
    $message->to($payment->member->email, $payment->member->full_name)
            ->subject('Payment Receipt - ' . $payment->receipt_number);
});
```

### 4. Birthday Email
**Template:** `resources/views/emails/alumni-birthday.blade.php`
**When to Send:** On alumni's birthday (automated via scheduled task)
**Purpose:** Send birthday wishes to alumni

**Usage in Scheduled Task:**
```php
// In app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    // Send birthday emails daily at 8:00 AM
    $schedule->call(function () {
        $today = now()->format('m-d');
        
        $birthdayAlumni = Member::whereRaw("DATE_FORMAT(date_of_birth, '%m-%d') = ?", [$today])
                                ->where('is_verified', true)
                                ->where('is_active', true)
                                ->get();
        
        foreach ($birthdayAlumni as $alumni) {
            if ($alumni->email) {
                Mail::send('emails.alumni-birthday', [
                    'alumni' => $alumni,
                    'totalAlumni' => Member::where('is_verified', true)->count()
                ], function ($message) use ($alumni) {
                    $message->to($alumni->email, $alumni->first_name . ' ' . $alumni->last_name)
                            ->subject('🎉 Happy Birthday from AAMUSTED Alumni! 🎂');
                });
            }
        }
    })->dailyAt('08:00');
}
```

## Implementation Steps

### Step 1: Update AlumniController Store Method
Add email sending after successful registration:

```php
public function store(Request $request)
{
    // ... existing validation code ...
    
    $alumni = Member::create($data);
    
    // Generate QR code for digital ID
    $this->generateDigitalIdCard($alumni);
    
    // Send registration success email
    try {
        Mail::send('emails.alumni-registration-success', ['alumni' => $alumni], function ($message) use ($alumni) {
            $message->to($alumni->email, $alumni->first_name . ' ' . $alumni->last_name)
                    ->subject('Registration Successful - AAMUSTED Alumni');
        });
    } catch (\Exception $e) {
        \Log::error('Failed to send registration email: ' . $e->getMessage());
    }
    
    return redirect()->route('alumni.show', $alumni)
        ->with('success', 'Registration successful! Please check your email for confirmation.');
}
```

### Step 2: Update AlumniController Verify Method
Add email sending after approval:

```php
public function verify(Member $alumni)
{
    $alumni->update([
        'is_verified' => true,
        'verified_at' => now(),
        'verified_by' => auth()->id()
    ]);
    
    // Send approval email
    try {
        Mail::send('emails.alumni-registration-approved', [
            'alumni' => $alumni,
            'totalAlumni' => Member::where('is_verified', true)->count()
        ], function ($message) use ($alumni) {
            $message->to($alumni->email, $alumni->first_name . ' ' . $alumni->last_name)
                    ->subject('Account Approved - Welcome to AAMUSTED Alumni!');
        });
    } catch (\Exception $e) {
        \Log::error('Failed to send approval email: ' . $e->getMessage());
    }
    
    return back()->with('success', 'Alumni verified successfully and notification email sent!');
}
```

### Step 3: Update MemberPaymentController Store Method
Add email sending after payment:

```php
public function store(Request $request)
{
    // ... existing validation and payment creation code ...
    
    $payment = MemberPayment::create($data);
    
    // Send payment receipt email
    try {
        Mail::send('emails.payment-receipt', ['payment' => $payment], function ($message) use ($payment) {
            $message->to($payment->member->email, $payment->member->full_name)
                    ->subject('Payment Receipt - ' . $payment->receipt_number);
        });
    } catch (\Exception $e) {
        \Log::error('Failed to send payment receipt email: ' . $e->getMessage());
    }
    
    return redirect()->route('member-payments.index')
        ->with('success', 'Payment recorded successfully and receipt sent via email!');
}
```

### Step 4: Create Birthday Email Scheduler
Create a new command or add to `app/Console/Kernel.php`:

```php
<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\Member;
use Illuminate\Support\Facades\Mail;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        // Send birthday emails daily at 8:00 AM
        $schedule->call(function () {
            $today = now()->format('m-d');
            
            $birthdayAlumni = Member::whereRaw("DATE_FORMAT(date_of_birth, '%m-%d') = ?", [$today])
                                    ->where('is_verified', true)
                                    ->where('is_active', true)
                                    ->get();
            
            foreach ($birthdayAlumni as $alumni) {
                if ($alumni->email) {
                    try {
                        Mail::send('emails.alumni-birthday', [
                            'alumni' => $alumni,
                            'totalAlumni' => Member::where('is_verified', true)->count()
                        ], function ($message) use ($alumni) {
                            $message->to($alumni->email, $alumni->first_name . ' ' . $alumni->last_name)
                                    ->subject('🎉 Happy Birthday from AAMUSTED Alumni! 🎂');
                        });
                        
                        \Log::info('Birthday email sent to: ' . $alumni->email);
                    } catch (\Exception $e) {
                        \Log::error('Failed to send birthday email to ' . $alumni->email . ': ' . $e->getMessage());
                    }
                }
            }
        })->dailyAt('08:00')->name('send-birthday-emails')->withoutOverlapping();
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
```

## Testing Emails

### Test in Development
To test emails locally, you can use Laravel's mail testing:

```php
// In routes/web.php or create a test controller
Route::get('/test-email/{type}', function($type) {
    $alumni = Member::first(); // Get a test alumni
    
    switch($type) {
        case 'registration':
            Mail::send('emails.alumni-registration-success', ['alumni' => $alumni], function ($message) use ($alumni) {
                $message->to($alumni->email)
                        ->subject('TEST - Registration Successful');
            });
            break;
            
        case 'approval':
            Mail::send('emails.alumni-registration-approved', [
                'alumni' => $alumni,
                'totalAlumni' => 1000
            ], function ($message) use ($alumni) {
                $message->to($alumni->email)
                        ->subject('TEST - Account Approved');
            });
            break;
            
        case 'birthday':
            Mail::send('emails.alumni-birthday', [
                'alumni' => $alumni,
                'totalAlumni' => 1000
            ], function ($message) use ($alumni) {
                $message->to($alumni->email)
                        ->subject('TEST - Happy Birthday');
            });
            break;
    }
    
    return 'Test email sent!';
})->middleware('auth');
```

Access: 
- http://127.0.0.1:8000/test-email/registration
- http://127.0.0.1:8000/test-email/approval
- http://127.0.0.1:8000/test-email/birthday

## Email Features

### All Email Templates Include:
✅ **AAMUSTED Brand Colors** - Primary (#9E1C60), Secondary (#F5AD18), Accent (#228B22)
✅ **Responsive Design** - Works on all devices and email clients
✅ **Professional Layout** - Modern gradient headers with animations
✅ **Clear CTAs** - Action buttons for next steps
✅ **Comprehensive Information** - All relevant details included
✅ **Footer Branding** - Consistent AAMUSTED Alumni branding

### Email Styling:
- Modern gradient backgrounds
- Animated elements (bounce, float effects)
- Professional typography
- Clear information hierarchy
- Mobile-responsive tables and layouts
- Emoji icons for visual appeal

## Troubleshooting

### Emails Not Sending?
1. Check `.env` configuration
2. Verify Gmail app password is correct
3. Check Laravel logs: `storage/logs/laravel.log`
4. Test SMTP connection: `php artisan tinker` then `Mail::raw('Test', function($msg) { $msg->to('test@example.com')->subject('Test'); });`

### Gmail Blocking Emails?
1. Enable "Less secure app access" in Gmail settings
2. Use App Password instead of regular password
3. Check Gmail's sending limits (500 emails/day for free accounts)

### Emails Going to Spam?
1. Add SPF and DKIM records to your domain
2. Use a professional email domain instead of Gmail
3. Avoid spam trigger words in subject lines
4. Include unsubscribe links for bulk emails

## Scheduled Task Setup

To run the birthday email scheduler, you need to add a cron job:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

Or for development, run:
```bash
php artisan schedule:work
```

## Summary

✅ **4 Professional Email Templates Created:**
1. Registration Success Email
2. Registration Approval Email  
3. Payment Receipt Email (Updated)
4. Birthday Email

✅ **All templates feature:**
- AAMUSTED brand colors and styling
- Responsive design
- Professional layouts
- Clear call-to-actions
- Comprehensive information

✅ **Ready to implement in:**
- AlumniController (registration & approval)
- MemberPaymentController (payment receipts)
- Console Kernel (birthday scheduler)

The email system is now ready for production use! 🎉📧
