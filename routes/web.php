<?php

// MEMBER CREATE, EDIT, UPDATE AND STORE ROUTES
Route::get('/add-member', [\App\Http\Controllers\MemberController::class, 'create'])->middleware(['auth', 'admin'])->name('members.create');
Route::post('/add-member', [\App\Http\Controllers\MemberController::class, 'store'])->middleware(['auth', 'admin'])->name('members.store');
Route::get('/members/{member}/edit', [\App\Http\Controllers\MemberController::class, 'edit'])->middleware(['auth', 'admin'])->name('members.edit');
Route::put('/members/{member}', [\App\Http\Controllers\MemberController::class, 'update'])->middleware(['auth', 'admin'])->name('members.update');
Route::get('/members/{member}', [\App\Http\Controllers\MemberController::class, 'show'])->middleware('auth:web,member')->name('members.show');
Route::get('/members/{member}/statement', [\App\Http\Controllers\MemberController::class, 'statement'])->middleware('auth:web,member')->name('members.statement');


use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentCategoryController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;



// Authentication Routes
Route::middleware('guest')->group(function () {
    // Unified Login (Admin, Staff, Members/Alumni)
    Route::get('login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
    

    
    // Password Reset
    Route::get('password/reset', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->middleware('throttle:5,1')->name('password.email');
    Route::get('password/reset/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->middleware('throttle:10,1')->name('password.reset.update');
});

Route::post('logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');




// Public Routes (accessible to everyone)
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::post('/membership-status', [\App\Http\Controllers\HomeController::class, 'membershipStatus'])->middleware('throttle:10,1')->name('membership.status');
// Mentorship from the public menu: sign in and have dues paid (the gate), then on to the mentor directory for this kind of user.
Route::get('/mentors', fn () => auth('member')->check() ? redirect()->route('member.find-mentors') : redirect()->route('mentorship.mentors'))
    ->middleware('dues.paid:mentors')->name('mentors.public');
Route::get('/stories', [\App\Http\Controllers\HomeController::class, 'stories'])->name('stories.index');
Route::get('/stories/{story}', [\App\Http\Controllers\HomeController::class, 'story'])->name('stories.show');

// Executives Routes
Route::get('/executives', [App\Http\Controllers\ExecutiveController::class, 'index'])->name('executives.index');

// Alumni System Routes
Route::prefix('alumni')->name('alumni.')->group(function () {
    // Public alumni directory
    Route::get('/', [App\Http\Controllers\AlumniController::class, 'index'])->name('index');
    Route::get('/register', [App\Http\Controllers\AlumniController::class, 'create'])->name('register');
    Route::post('/register', [App\Http\Controllers\AlumniController::class, 'store'])->name('store');
    Route::get('/check-index', [App\Http\Controllers\AlumniController::class, 'checkIndex'])->middleware('throttle:20,1')->name('check-index');
    Route::get('/batch/{year}', [App\Http\Controllers\AlumniController::class, 'batchLookup'])->name('batch');
    
    // Bulk import routes (admin only)
    Route::middleware(['auth'])->group(function () {
        Route::get('/bulk-import', [App\Http\Controllers\AlumniController::class, 'showBulkImport'])->name('bulk-import');
        Route::post('/bulk-import', [App\Http\Controllers\AlumniController::class, 'bulkImport'])->name('bulk-import.store');
        Route::get('/download-template', [App\Http\Controllers\AlumniController::class, 'downloadTemplate'])->name('download-template');
    });
    
    Route::get('/{alumni}', [App\Http\Controllers\AlumniController::class, 'show'])->name('show');
    
    // Authenticated alumni routes
    Route::middleware(['auth'])->group(function () {
        Route::get('/{alumni}/edit', [App\Http\Controllers\AlumniController::class, 'edit'])->name('edit');
        Route::put('/{alumni}', [App\Http\Controllers\AlumniController::class, 'update'])->name('update');
        Route::get('/{alumni}/digital-id', [App\Http\Controllers\AlumniController::class, 'downloadDigitalId'])->name('digital-id');
        
        // Admin only routes
        Route::middleware(['admin'])->group(function () {
            Route::patch('/{alumni}/verify', [App\Http\Controllers\AlumniController::class, 'verify'])->name('verify');
        });
    });
});

// Mentorship System Routes
Route::prefix('mentorship')->name('mentorship.')->middleware(['auth'])->group(function () {
    Route::get('/', [App\Http\Controllers\MentorshipController::class, 'index'])->name('index');
    Route::get('/mentors', [App\Http\Controllers\MentorshipController::class, 'mentors'])->name('mentors');
    Route::post('/request/{mentor}', [App\Http\Controllers\MentorshipController::class, 'requestMentorship'])->name('request');
    Route::get('/{mentorship}', [App\Http\Controllers\MentorshipController::class, 'show'])->name('show');
    Route::put('/{mentorship}', [App\Http\Controllers\MentorshipController::class, 'update'])->name('update');
    Route::post('/{mentorship}/respond', [App\Http\Controllers\MentorshipController::class, 'respondToRequest'])->name('respond');
    Route::post('/{mentorship}/complete', [App\Http\Controllers\MentorshipController::class, 'complete'])->name('complete');
    Route::post('/{mentorship}/cancel', [App\Http\Controllers\MentorshipController::class, 'cancel'])->name('cancel');
    
    // Admin routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/statistics', [App\Http\Controllers\MentorshipController::class, 'statistics'])->name('statistics');
    });
});

// Halls & Hostels Management Routes
Route::prefix('halls')->name('halls.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [App\Http\Controllers\HallController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\HallController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\HallController::class, 'store'])->name('store');
    Route::get('/{hall}', [App\Http\Controllers\HallController::class, 'show'])->name('show');
    Route::get('/{hall}/edit', [App\Http\Controllers\HallController::class, 'edit'])->name('edit');
    Route::put('/{hall}', [App\Http\Controllers\HallController::class, 'update'])->name('update');
    Route::delete('/{hall}', [App\Http\Controllers\HallController::class, 'destroy'])->name('destroy');
    Route::post('/{hall}/toggle-status', [App\Http\Controllers\HallController::class, 'toggleStatus'])->name('toggle-status');
    Route::get('/{hall}/alumni', [App\Http\Controllers\HallController::class, 'alumni'])->name('alumni');
});

// Job Board Routes
Route::prefix('jobs')->name('jobs.')->group(function () {
    // Public job listings
    Route::get('/', [App\Http\Controllers\JobBoardController::class, 'index'])->middleware('dues.paid:jobs')->name('index');
    Route::get('/{job}', [App\Http\Controllers\JobBoardController::class, 'show'])->middleware('dues.paid:jobs')->name('show');
    
    // Authenticated user routes
    Route::middleware(['auth'])->group(function () {
        Route::get('/create', [App\Http\Controllers\JobBoardController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\JobBoardController::class, 'store'])->name('store');
        Route::get('/{job}/edit', [App\Http\Controllers\JobBoardController::class, 'edit'])->name('edit');
        Route::put('/{job}', [App\Http\Controllers\JobBoardController::class, 'update'])->name('update');
        Route::delete('/{job}', [App\Http\Controllers\JobBoardController::class, 'destroy'])->name('destroy');
        
        // Job applications
        Route::post('/{job}/apply', [App\Http\Controllers\JobBoardController::class, 'apply'])->middleware('dues.paid:jobs')->name('apply');
        Route::get('/my/applications', [App\Http\Controllers\JobBoardController::class, 'myApplications'])->name('my-applications');
        Route::get('/my/postings', [App\Http\Controllers\JobBoardController::class, 'myPostings'])->name('my-postings');
        
        // Job poster routes
        Route::get('/{job}/applications', [App\Http\Controllers\JobBoardController::class, 'applications'])->name('applications');
        Route::put('/applications/{application}/status', [App\Http\Controllers\JobBoardController::class, 'updateApplicationStatus'])->name('applications.status');
        Route::get('/applications/{application}/resume', [App\Http\Controllers\JobBoardController::class, 'downloadResume'])->name('applications.resume');
        
        // Admin routes
        Route::middleware(['admin'])->group(function () {
            Route::get('/statistics', [App\Http\Controllers\JobBoardController::class, 'statistics'])->name('statistics');
        });
    });
});

// Analytics Dashboard Routes
// The old analytics screens never had their views built (and queried columns that do not exist), so they
// 500ed once the permission check passed. Everything now lands on the yearly report + KPIs page.
Route::prefix('analytics')->name('analytics.')->middleware(['auth', 'admin'])->group(function () {
    foreach (['index' => '/', 'demographics' => '/demographics', 'financial' => '/financial', 'careers' => '/careers', 'engagement' => '/engagement', 'export' => '/export'] as $name => $uri) {
        Route::get($uri, fn () => redirect()->route('admin.reports.yearly'))->name($name);
    }
});

// Member First Login Routes (the first-login middleware keeps unactivated members on the activation step)
Route::middleware(['auth:member', 'member.first.login'])->group(function () {
    Route::get('/member/first-login/activate', [App\Http\Controllers\Member\FirstLoginController::class, 'showActivate'])->name('member.first-login.activate');
    Route::get('/member/first-login/email', [App\Http\Controllers\Member\FirstLoginController::class, 'showEmailForm'])->name('member.first-login.email');
    Route::post('/member/first-login/email', [App\Http\Controllers\Member\FirstLoginController::class, 'updateEmail'])->name('member.first-login.email.update');
    Route::get('/member/first-login/password', [App\Http\Controllers\Member\FirstLoginController::class, 'showPasswordForm'])->name('member.first-login.password');
    Route::post('/member/first-login/password', [App\Http\Controllers\Member\FirstLoginController::class, 'updatePassword'])->name('member.first-login.password.update');
});

// Dashboard Routes (Role-based access)
// Check both web and member guards for authentication
Route::middleware(['auth:web,member', 'member.first.login'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/leadership', [\App\Http\Controllers\ExecutiveController::class, 'leadership'])->name('dashboard.leadership');
    

});

// Admin-only Routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/activity-logs/visitors', [ActivityLogController::class, 'visitors'])->name('activity-logs.visitors');
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
});

// Public Donation routes (no authentication required)
Route::get('/pay', [\App\Http\Controllers\DonationController::class, 'publicCreate'])->name('donations.public.create');
Route::post('/donations/initialize', [\App\Http\Controllers\DonationController::class, 'initialize'])->name('donations.initialize');
Route::get('/donations/verify', [\App\Http\Controllers\DonationController::class, 'verify'])->name('donations.verify');
Route::get('/donations/success/{donation}', [\App\Http\Controllers\DonationController::class, 'success'])->name('donations.success');

// Admin Donation routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/donations', [\App\Http\Controllers\DonationController::class, 'index'])->name('donations.index');
    Route::get('/donations/create', [\App\Http\Controllers\DonationController::class, 'create'])->name('donations.create');
    Route::get('/donations/stats', [\App\Http\Controllers\DonationController::class, 'stats'])->name('donations.stats');
    Route::get('/donations/export', [\App\Http\Controllers\DonationController::class, 'export'])->name('donations.export');
    Route::get('/donations/top-donors', [\App\Http\Controllers\DonationController::class, 'topDonors'])->name('donations.top-donors');
});

// SMS routes
Route::middleware(['auth'])->group(function () {
    Route::get('/sms', [App\Http\Controllers\SmsController::class, 'index'])->name('sms.index');
    Route::get('/sms/create', [App\Http\Controllers\SmsController::class, 'create'])->name('sms.create');
    Route::post('/sms', [App\Http\Controllers\SmsController::class, 'store'])->name('sms.store');
    Route::get('/sms/{id}', [App\Http\Controllers\SmsController::class, 'show'])->name('sms.show');
    Route::post('/sms/{id}/cancel', [App\Http\Controllers\SmsController::class, 'cancel'])->name('sms.cancel');
    Route::get('/sms/{id}/delivery-report', [App\Http\Controllers\SmsController::class, 'deliveryReport'])->name('sms.delivery-report');
    Route::get('/sms/stats', [App\Http\Controllers\SmsController::class, 'stats'])->name('sms.stats');
    Route::post('/sms/process-scheduled', [App\Http\Controllers\SmsController::class, 'processScheduled'])->name('sms.process-scheduled');
});

// SMS Templates routes (Alternative path)
Route::middleware(['auth'])->group(function () {
    Route::get('/message-templates', [App\Http\Controllers\SmsTemplateController::class, 'index'])->name('message.templates.index');
    Route::get('/message-templates/create', [App\Http\Controllers\SmsTemplateController::class, 'create'])->name('message.templates.create');
    Route::post('/message-templates', [App\Http\Controllers\SmsTemplateController::class, 'store'])->name('message.templates.store');
    Route::get('/message-templates/{template}', [App\Http\Controllers\SmsTemplateController::class, 'show'])->name('message.templates.show');
    Route::get('/message-templates/{template}/edit', [App\Http\Controllers\SmsTemplateController::class, 'edit'])->name('message.templates.edit');
    Route::put('/message-templates/{template}', [App\Http\Controllers\SmsTemplateController::class, 'update'])->name('message.templates.update');
    Route::delete('/message-templates/{template}', [App\Http\Controllers\SmsTemplateController::class, 'destroy'])->name('message.templates.destroy');
    Route::post('/message-templates/{template}/toggle-status', [App\Http\Controllers\SmsTemplateController::class, 'toggleStatus'])->name('message.templates.toggle-status');
    Route::post('/message-templates/{template}/duplicate', [App\Http\Controllers\SmsTemplateController::class, 'duplicate'])->name('message.templates.duplicate');
    Route::post('/message-templates/{template}/preview', [App\Http\Controllers\SmsTemplateController::class, 'preview'])->name('message.templates.preview');
});

// SMS Templates routes (Original path - keep for backward compatibility)
Route::prefix('sms/templates')->middleware(['auth'])->group(function () {
    Route::get('/', [App\Http\Controllers\SmsTemplateController::class, 'index'])->name('sms.templates.index');
    Route::get('/create', [App\Http\Controllers\SmsTemplateController::class, 'create'])->name('sms.templates.create');
    Route::post('/', [App\Http\Controllers\SmsTemplateController::class, 'store'])->name('sms.templates.store');
    Route::get('/{template}', [App\Http\Controllers\SmsTemplateController::class, 'show'])->name('sms.templates.show');
    Route::get('/{template}/edit', [App\Http\Controllers\SmsTemplateController::class, 'edit'])->name('sms.templates.edit');
    Route::put('/{template}', [App\Http\Controllers\SmsTemplateController::class, 'update'])->name('sms.templates.update');
    Route::delete('/{template}', [App\Http\Controllers\SmsTemplateController::class, 'destroy'])->name('sms.templates.destroy');
    Route::post('/{template}/toggle-status', [App\Http\Controllers\SmsTemplateController::class, 'toggleStatus'])->name('sms.templates.toggle-status');
    Route::post('/{template}/duplicate', [App\Http\Controllers\SmsTemplateController::class, 'duplicate'])->name('sms.templates.duplicate');
    Route::post('/{template}/preview', [App\Http\Controllers\SmsTemplateController::class, 'preview'])->name('sms.templates.preview');
});

// SMS Credits routes (Alternative path)
Route::middleware(['auth'])->group(function () {
    Route::get('/message-credits', [App\Http\Controllers\SmsCreditController::class, 'index'])->name('message.credits.index');
    Route::get('/message-credits/purchase', [App\Http\Controllers\SmsCreditController::class, 'purchase'])->name('message.credits.purchase');
    Route::post('/message-credits/link', [App\Http\Controllers\SmsCreditController::class, 'link'])->middleware('throttle:10,1')->name('message.credits.link');
    Route::get('/message-credits/verify', [App\Http\Controllers\SmsCreditController::class, 'verify'])->name('message.credits.verify');
    Route::get('/message-credits/transactions', [App\Http\Controllers\SmsCreditController::class, 'transactions'])->name('message.credits.transactions');
    Route::get('/message-credits/balance', [App\Http\Controllers\SmsCreditController::class, 'balance'])->name('message.credits.balance');
    Route::get('/message-credits/sender-ids', [App\Http\Controllers\SmsCreditController::class, 'senderIds'])->middleware(['admin'])->name('message.credits.sender-ids');
    Route::post('/message-credits/sender-ids', [App\Http\Controllers\SmsCreditController::class, 'registerSenderId'])->middleware(['admin', 'throttle:10,1'])->name('message.credits.sender-ids.store');
    Route::post('/message-credits/add-credits', [App\Http\Controllers\SmsCreditController::class, 'addCredits'])->middleware(['admin'])->name('message.credits.add');
});

// SMS Credits routes (Original path - keep for backward compatibility)
Route::prefix('sms/credits')->middleware(['auth'])->group(function () {
    Route::get('/', [App\Http\Controllers\SmsCreditController::class, 'index'])->name('sms.credits.index');
    Route::get('/purchase', [App\Http\Controllers\SmsCreditController::class, 'purchase'])->name('sms.credits.purchase');
    Route::post('/initialize', [App\Http\Controllers\SmsCreditController::class, 'initialize'])->name('sms.credits.initialize');
    Route::get('/verify', [App\Http\Controllers\SmsCreditController::class, 'verify'])->name('sms.credits.verify');
    Route::get('/transactions', [App\Http\Controllers\SmsCreditController::class, 'transactions'])->name('sms.credits.transactions');
    Route::get('/balance', [App\Http\Controllers\SmsCreditController::class, 'balance'])->name('sms.credits.balance');
    Route::post('/add-credits', [App\Http\Controllers\SmsCreditController::class, 'addCredits'])->middleware(['admin'])->name('sms.credits.add');
});

// Finance Management Routes
Route::prefix('finance')->name('finance.')->middleware(['auth'])->group(function () {
    Route::get('/', [App\Http\Controllers\FinanceController::class, 'index'])->name('index');
    Route::get('/transactions', [App\Http\Controllers\FinanceController::class, 'transactions'])->name('transactions');
    Route::get('/create', [App\Http\Controllers\FinanceController::class, 'create'])->name('create');
    Route::post('/store', [App\Http\Controllers\FinanceController::class, 'store'])->name('store');
    Route::get('/{transaction}', [App\Http\Controllers\FinanceController::class, 'show'])->name('show');
    Route::post('/{transaction}/approve', [App\Http\Controllers\FinanceController::class, 'approve'])->name('approve');
    Route::post('/{transaction}/reject', [App\Http\Controllers\FinanceController::class, 'reject'])->name('reject');
    
    // Finance Categories Routes
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/', [App\Http\Controllers\FinanceCategoryController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\FinanceCategoryController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\FinanceCategoryController::class, 'store'])->name('store');
        Route::get('/{category}', [App\Http\Controllers\FinanceCategoryController::class, 'show'])->name('show');
        Route::get('/{category}/edit', [App\Http\Controllers\FinanceCategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [App\Http\Controllers\FinanceCategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [App\Http\Controllers\FinanceCategoryController::class, 'destroy'])->name('destroy');
        Route::patch('/{category}/toggle', [App\Http\Controllers\FinanceCategoryController::class, 'toggle'])->name('toggle');
    });
});

// Member Payments Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/member-payments', [App\Http\Controllers\MemberPaymentController::class, 'index'])->name('member-payments.index');
    Route::get('/member-payments/create', [App\Http\Controllers\MemberPaymentController::class, 'create'])->name('member-payments.create');
    Route::post('/member-payments', [App\Http\Controllers\MemberPaymentController::class, 'store'])->name('member-payments.store');
    Route::get('/member-payments/{payment}', [App\Http\Controllers\MemberPaymentController::class, 'show'])->name('member-payments.show');
    Route::get('/member-payments/{payment}/edit', [App\Http\Controllers\MemberPaymentController::class, 'edit'])->name('member-payments.edit');
    Route::put('/member-payments/{payment}', [App\Http\Controllers\MemberPaymentController::class, 'update'])->name('member-payments.update');
    Route::delete('/member-payments/{payment}', [App\Http\Controllers\MemberPaymentController::class, 'destroy'])->name('member-payments.destroy');
    Route::post('/member-payments/{payment}/resend-sms', [App\Http\Controllers\MemberPaymentController::class, 'resendSms'])->name('member-payments.resend-sms');
    Route::get('/member-payments-export', [App\Http\Controllers\MemberPaymentController::class, 'export'])->name('member-payments.export');
});

// System Configuration Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/system-config', [App\Http\Controllers\GatewaySettingController::class, 'index'])->name('system.config.index');
    Route::put('/system-config/{gateway}', [App\Http\Controllers\GatewaySettingController::class, 'update'])->name('system.config.update');
    Route::post('/system-config/{gateway}/test', [App\Http\Controllers\GatewaySettingController::class, 'test'])->name('system.config.test');
});

// Attendance Routes
Route::prefix('attendance')->name('attendance.')->middleware(['auth'])->group(function () {
    Route::get('/', [App\Http\Controllers\AttendanceController::class, 'index'])->name('index');
    Route::get('/statistics', [App\Http\Controllers\AttendanceController::class, 'statistics'])->name('statistics');
    Route::get('/export', [App\Http\Controllers\AttendanceController::class, 'export'])->name('export');
    
    // Event-specific attendance routes
    Route::get('/event/{event}', [App\Http\Controllers\AttendanceController::class, 'show'])->name('show');
    Route::post('/event/{event}/manual', [App\Http\Controllers\AttendanceController::class, 'manualEntry'])->name('manual-entry');
    Route::post('/event/{event}/bulk', [App\Http\Controllers\AttendanceController::class, 'bulkEntry'])->name('bulk-entry');
    
    // QR Code routes
    Route::get('/event/{event}/qr', [App\Http\Controllers\AttendanceController::class, 'showQr'])->name('qr.show');
    Route::get('/qr-display/{qrCode}', [App\Http\Controllers\AttendanceController::class, 'displayQr'])->name('qr-display');
    Route::post('/event/{event}/qr/generate', [App\Http\Controllers\AttendanceController::class, 'generateQr'])->name('qr.generate');
    Route::post('/qr/{qrCode}/deactivate', [App\Http\Controllers\AttendanceController::class, 'deactivateQr'])->name('qr.deactivate');
    
    // Attendance marking routes
    Route::post('/checkout/{attendance}', [App\Http\Controllers\AttendanceController::class, 'checkOut'])->name('checkout');
});

// Public attendance scanning routes (no auth required)
Route::get('/scan/{token}', [App\Http\Controllers\AttendanceController::class, 'scan'])->name('attendance.scan');
Route::post('/mark-attendance', [App\Http\Controllers\AttendanceController::class, 'markAttendance'])->name('attendance.mark');


// Program Registration Routes (Public Access)
Route::get('/programs', [App\Http\Controllers\ProgramRegistrationController::class, 'programs'])->name('programs.index');
Route::get('/programs/{program}', [App\Http\Controllers\ProgramRegistrationController::class, 'show'])->name('programs.show');
Route::get('/programs/{program}/register', [App\Http\Controllers\ProgramRegistrationController::class, 'create'])->name('programs.register');
Route::post('/programs/{program}/register', [App\Http\Controllers\ProgramRegistrationController::class, 'store'])->name('programs.register.store');
Route::get('/programs/{program}/registration/{registration}/success', [App\Http\Controllers\ProgramRegistrationController::class, 'success'])->name('programs.registration.success');
Route::get('/programs/{program}/registration/{registration}', [App\Http\Controllers\ProgramRegistrationController::class, 'showRegistration'])->name('programs.registration.show');

// File download routes for program registrations
Route::get('/programs/files/{registration}/{filename}', [App\Http\Controllers\ProgramRegistrationController::class, 'downloadFile'])
    ->name('programs.files.download')
    ->where('filename', '.*');
Route::get('/programs/{program}/registration/{registration}/edit', [App\Http\Controllers\ProgramRegistrationController::class, 'edit'])->name('programs.registration.edit');
Route::put('/programs/{program}/registration/{registration}', [App\Http\Controllers\ProgramRegistrationController::class, 'update'])->name('programs.registration.update');
Route::post('/programs/{program}/registration/{registration}/cancel', [App\Http\Controllers\ProgramRegistrationController::class, 'cancel'])->name('programs.registration.cancel');
Route::get('/programs/{program}/registration/{registration}/file/{fileIndex}', [App\Http\Controllers\ProgramRegistrationController::class, 'downloadFile'])->name('programs.registration.file.download');

// Member Authentication Routes
Route::prefix('member')->name('member.')->group(function () {
    // Guest routes
    Route::middleware('guest:member')->group(function () {
        // One sign-in page for everyone: /login accepts staff, and members by email or index number.
        Route::get('/login', fn () => redirect()->route('login'))->name('login');
        Route::post('/login', [App\Http\Controllers\MemberAuthController::class, 'login']);
    });

    // Authenticated member routes
    Route::middleware(['auth:member', 'member.first.login'])->group(function () {
        Route::post('/logout', [App\Http\Controllers\MemberAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [App\Http\Controllers\MemberAuthController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [App\Http\Controllers\MemberAuthController::class, 'profile'])->name('profile');
        Route::put('/profile', [App\Http\Controllers\MemberAuthController::class, 'updateProfile'])->name('profile.update');
        Route::post('/password/change', [App\Http\Controllers\MemberAuthController::class, 'changePassword'])->name('password.change');
        Route::post('/activation/pay', [App\Http\Controllers\MemberDuesController::class, 'activate'])->middleware('throttle:10,1')->name('activation.pay');
        Route::post('/dues/topup', [App\Http\Controllers\MemberDuesController::class, 'topup'])->middleware('throttle:6,1')->name('dues.topup');
        Route::get('/dues/topup/{reference}', [App\Http\Controllers\MemberDuesController::class, 'status'])->middleware('throttle:60,1')->name('dues.topup.status');
        Route::get('/payments', [App\Http\Controllers\MemberDuesController::class, 'history'])->name('payments.history');
        Route::post('/enable-mentoring', [App\Http\Controllers\MemberAuthController::class, 'enableMentoring'])->name('enable-mentoring');
        
        // Mentorship routes
        Route::get('/find-mentors', [App\Http\Controllers\MentorshipController::class, 'find'])->name('find-mentors');
        Route::post('/request-mentor/{mentor}', [App\Http\Controllers\MentorshipController::class, 'request'])->name('request-mentor');
        Route::post('/mentorship/{mentorship}/respond', [App\Http\Controllers\MentorshipController::class, 'respond'])->name('mentorship.respond');
        
        // Member portal routes
        Route::get('/donations', function () { return view('member.donations.index'); })->name('donations.index');
        Route::get('/donations/create', function () { return view('member.donations.create'); })->name('donations.create');
        Route::get('/events', function () { return view('member.events.index'); })->name('events.index');
        Route::get('/events/{event}', function () { return view('member.events.show'); })->name('events.show');
        Route::get('/ministries', function () { return view('member.ministries.index'); })->name('ministries.index');
        
        // Family management routes
        Route::get('/family', [App\Http\Controllers\Member\MemberFamilyController::class, 'index'])->name('family.index');
        Route::get('/family/create', [App\Http\Controllers\Member\MemberFamilyController::class, 'create'])->name('family.create');
        Route::post('/family', [App\Http\Controllers\Member\MemberFamilyController::class, 'store'])->name('family.store');
        Route::get('/family/member/{familyMember}', [App\Http\Controllers\Member\MemberFamilyController::class, 'showMember'])->name('family.show-member');
        Route::get('/family/export', [App\Http\Controllers\Member\MemberFamilyController::class, 'exportFamily'])->name('family.export');
        
        // Testimonies routes
        Route::resource('testimonies', App\Http\Controllers\Member\TestimonyController::class);
        Route::get('/my-testimonies', [App\Http\Controllers\Member\TestimonyController::class, 'myTestimonies'])->name('testimonies.my-testimonies');
        
        // Prayer Requests routes
        Route::resource('prayer-requests', App\Http\Controllers\Member\PrayerRequestController::class);
        Route::get('/my-prayer-requests', [App\Http\Controllers\Member\PrayerRequestController::class, 'myRequests'])->name('prayer-requests.my-requests');
        Route::post('/prayer-requests/{prayerRequest}/pray', [App\Http\Controllers\Member\PrayerRequestController::class, 'pray'])->name('prayer-requests.pray');
        Route::post('/prayer-requests/{prayerRequest}/mark-answered', [App\Http\Controllers\Member\PrayerRequestController::class, 'markAnswered'])->name('prayer-requests.mark-answered');
        
        Route::get('/settings', function () { return view('member.settings.index'); })->name('settings.index');
        Route::get('/help', function () { return view('member.help.index'); })->name('help.index');
    });
});

// Protected Routes (accessible to both web and member guards after first login)
Route::middleware(['auth:web,member', 'member.first.login'])->group(function () {
    // Password Change Routes
    Route::get('/password/change', [\App\Http\Controllers\PasswordController::class, 'edit'])->name('password.change');
    Route::put('/password/update', [\App\Http\Controllers\PasswordController::class, 'update'])->name('password.update');

    
    // User Profile
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    
    // Church Management Routes (Available to all authenticated users)
    
    // Members - View access for all users (both web and member guards)
    Route::get('/members', [\App\Http\Controllers\MemberController::class, 'index'])->name('members.index');
    Route::get('/members/statistics', [\App\Http\Controllers\MemberController::class, 'statistics'])->name('members.statistics');
    
    // Events - View and register access for all users
    Route::get('/events', [\App\Http\Controllers\EventController::class, 'index'])->name('events.index');
    Route::get('/events/{event}', [\App\Http\Controllers\EventController::class, 'show'])->name('events.show');
    Route::post('/events/{event}/register', [\App\Http\Controllers\EventController::class, 'register'])->name('events.register');
    
    // Simple event creation routes
    Route::get('/create-event', function() {
        $ministries = \App\Models\Ministry::orderBy('name')->get();
        return view('events.create', compact('ministries'));
    })->name('create.event');
    
    Route::post('/create-event', function(\Illuminate\Http\Request $request) {
        try {
            // Basic validation
            $request->validate([
                'title' => 'required|string|max:255',
                'event_type' => 'required|string',
                'start_datetime' => 'required|date|after:now',
                'end_datetime' => 'nullable|date|after:start_datetime',
                'location' => 'nullable|string|max:255',
                'description' => 'nullable|string|max:1000',
                'ministry_id' => 'nullable|exists:ministries,id',
                'status' => 'required|in:draft,published',
            ]);
            
            $event = \App\Models\Event::create([
                'title' => $request->title,
                'description' => $request->description,
                'event_type' => $request->event_type,
                'start_datetime' => $request->start_datetime,
                'end_datetime' => $request->end_datetime,
                'location' => $request->location,
                'ministry_id' => $request->ministry_id ?: null,
                'organizer_id' => auth()->id() ?: 1, // Use authenticated user or default
                'status' => $request->status, // User-selected status: draft or published
                'requires_registration' => false,
                'is_all_day' => false,
            ]);
            
            return redirect('/events')->with('success', 'Event "' . $event->title . '" created successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            \Log::error('Event creation failed: ' . $e->getMessage());
            return back()->with('error', 'Error creating event. Please try again.')->withInput();
        }
    })->name('store.event');
    
    // Ministries - View access for all users
    Route::get('/ministries', [\App\Http\Controllers\MinistryController::class, 'index'])->name('ministries.index');
    Route::get('/ministries/{ministry}', [\App\Http\Controllers\MinistryController::class, 'show'])->name('ministries.show');
    
    // Ministry creation - accessible to all authenticated users
    Route::get('/new-ministry', [\App\Http\Controllers\MinistryController::class, 'create'])->name('ministries.create.public');
    Route::post('/new-ministry', [\App\Http\Controllers\MinistryController::class, 'store'])->name('ministries.store.public');
    
    // Ministry member management - accessible to all authenticated users
    Route::get('/ministries/{ministry}/members', [\App\Http\Controllers\MinistryController::class, 'manageMembers'])->name('ministries.members.manage');
    Route::post('/ministries/{ministry}/members', [\App\Http\Controllers\MinistryController::class, 'addMember'])->name('ministries.members.add');
    Route::delete('/ministries/{ministry}/members/{member}', [\App\Http\Controllers\MinistryController::class, 'removeMember'])->name('ministries.members.remove');
    Route::patch('/ministries/{ministry}/members/{member}', [\App\Http\Controllers\MinistryController::class, 'updateMemberRole'])->name('ministries.members.update');
    
    // Families - View access for all users
    Route::get('/families', [\App\Http\Controllers\FamilyController::class, 'index'])->name('families.index');
    Route::get('/families/{family}', [\App\Http\Controllers\FamilyController::class, 'show'])->name('families.show');
    
    // Announcements - View access for all users
    Route::get('/announcements', [\App\Http\Controllers\AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/{announcement}', [\App\Http\Controllers\AnnouncementController::class, 'show'])->name('announcements.show');
    
    // User Dashboard and Portal Routes
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('users.dashboard');
    Route::get('/portal', [UserController::class, 'portal'])->name('users.portal');
    Route::get('/portal/documents', [UserController::class, 'portalDocuments'])->name('users.portal.documents');
    Route::get('/portal/bulk-upload', [UserController::class, 'bulkUploadForm'])->name('users.portal.bulk-upload');
    Route::post('/portal/bulk-upload', [UserController::class, 'bulkUploadStore'])->name('users.portal.bulk-upload.store');
    
    // Document Access Routes (for all authenticated users)
    Route::get('/documents/{document}/view', [DocumentController::class, 'view'])->name('documents.view');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::post('/documents/{document}/print', [DocumentController::class, 'print'])->name('documents.print');
    
    // API Routes for AJAX requests
    Route::prefix('api')->group(function () {
        Route::get('/documents/{document}/preview', [DocumentController::class, 'preview'])->name('api.documents.preview');
        Route::get('/categories', [DocumentCategoryController::class, 'apiIndex'])->name('api.categories.index');
        Route::get('/members/statistics', [\App\Http\Controllers\MemberController::class, 'statistics'])->name('api.members.statistics');
    });
    
    // Old problematic route - removed

    // Admin Only Routes
    Route::middleware(['auth', 'admin'])->group(function () {
        // User Management
        Route::resource('users', UserController::class);
        Route::get('/users/search', [UserController::class, 'search'])->name('users.search');
        Route::get('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::put('/users/{user}/update-password', [UserController::class, 'updatePassword'])->name('users.update-password');

        // Church Management - Admin Only Routes
        
        // Members Management (Admin Only) - Edit/Update routes moved to top level
        Route::delete('/members/{member}', [\App\Http\Controllers\MemberController::class, 'destroy'])->name('members.destroy');
        Route::get('/members/export', [\App\Http\Controllers\MemberController::class, 'export'])->name('members.export');
        Route::get('/members/{member}/id-card', [\App\Http\Controllers\MemberController::class, 'generateIdCard'])->name('members.id-card');
        
        // Families Management (Admin Only)
        Route::resource('families', \App\Http\Controllers\FamilyController::class)->except(['index', 'show']);
        Route::post('families/bulk-action', [\App\Http\Controllers\FamilyController::class, 'bulkAction'])->name('families.bulk-action');
        Route::get('families/export', [\App\Http\Controllers\FamilyController::class, 'export'])->name('families.export');
        
        // Alternative family creation route
        Route::get('family/new', [\App\Http\Controllers\FamilyController::class, 'create'])->name('family.new');
        Route::post('family/new', [\App\Http\Controllers\FamilyController::class, 'store'])->name('family.store');
        
        // Family member management API routes
        Route::get('/api/families/{family}/members', [\App\Http\Controllers\FamilyController::class, 'getFamilyMembers']);
        Route::post('/api/families/{family}/members', [\App\Http\Controllers\FamilyController::class, 'addMemberToFamily']);
        Route::delete('/api/families/{family}/members/{member}', [\App\Http\Controllers\FamilyController::class, 'removeMemberFromFamily']);
        Route::get('/api/members/available', [\App\Http\Controllers\FamilyController::class, 'getAvailableMembers']);
        
        // Ministries Management (Admin Only)
        Route::resource('ministries', \App\Http\Controllers\MinistryController::class)->except(['index', 'show']);
        
        // Events Management (Admin Only)
        Route::resource('events', \App\Http\Controllers\EventController::class)->except(['index', 'show']);
        Route::post('/events/{event}/check-in/{attendance}', [\App\Http\Controllers\EventController::class, 'checkIn'])->name('events.check-in');
        
        // Donations Management (Admin Only)
        Route::resource('donations', \App\Http\Controllers\DonationController::class);
        Route::post('/donations/{donation}/send-receipt', [\App\Http\Controllers\DonationController::class, 'sendReceipt'])->name('donations.send-receipt');
        Route::post('/donations/{donation}/generate-receipt', [\App\Http\Controllers\DonationController::class, 'generateReceipt'])->name('donations.generate-receipt');
        Route::get('/donations/{donation}/receipt/download', [\App\Http\Controllers\DonationController::class, 'downloadReceipt'])->name('donations.receipt.download');
        
        // Announcements Management (Admin Only)
        Route::resource('announcements', \App\Http\Controllers\AnnouncementController::class)->except(['index', 'show']);
        
        // Testimonies Management (Admin Only)
        Route::prefix('admin/testimonies')->name('admin.testimonies.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\TestimonyController::class, 'index'])->name('index');
            Route::get('/{testimony}', [\App\Http\Controllers\Admin\TestimonyController::class, 'show'])->name('show');
            Route::post('/{testimony}/approve', [\App\Http\Controllers\Admin\TestimonyController::class, 'approve'])->name('approve');
            Route::post('/{testimony}/reject', [\App\Http\Controllers\Admin\TestimonyController::class, 'reject'])->name('reject');
            Route::delete('/{testimony}', [\App\Http\Controllers\Admin\TestimonyController::class, 'destroy'])->name('destroy');
            Route::post('/bulk-action', [\App\Http\Controllers\Admin\TestimonyController::class, 'bulkAction'])->name('bulk-action');
            Route::get('/export/csv', [\App\Http\Controllers\Admin\TestimonyController::class, 'export'])->name('export');
        });
        
        // Prayer Requests Management (Admin Only)
        Route::prefix('admin/prayer-requests')->name('admin.prayer-requests.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\PrayerRequestController::class, 'index'])->name('index');
            Route::get('/{prayerRequest}', [\App\Http\Controllers\Admin\PrayerRequestController::class, 'show'])->name('show');
            Route::post('/{prayerRequest}/mark-answered', [\App\Http\Controllers\Admin\PrayerRequestController::class, 'markAnswered'])->name('mark-answered');
            Route::post('/{prayerRequest}/reopen', [\App\Http\Controllers\Admin\PrayerRequestController::class, 'reopen'])->name('reopen');
            Route::post('/{prayerRequest}/close', [\App\Http\Controllers\Admin\PrayerRequestController::class, 'close'])->name('close');
            Route::delete('/{prayerRequest}', [\App\Http\Controllers\Admin\PrayerRequestController::class, 'destroy'])->name('destroy');
            Route::post('/bulk-action', [\App\Http\Controllers\Admin\PrayerRequestController::class, 'bulkAction'])->name('bulk-action');
            Route::get('/export/csv', [\App\Http\Controllers\Admin\PrayerRequestController::class, 'export'])->name('export');
            Route::get('/statistics/overview', [\App\Http\Controllers\Admin\PrayerRequestController::class, 'statistics'])->name('statistics');
        });

        // Academic Structure Management Routes (Admin Only)
        Route::prefix('admin')->name('admin.')->group(function () {
            // Faculties Management
            Route::resource('faculties', \App\Http\Controllers\Admin\FacultyController::class);
            
            // Departments Management
            Route::resource('departments', \App\Http\Controllers\Admin\DepartmentController::class);
            
            // Academic Programs Management
            Route::resource('academic-programs', App\Http\Controllers\Admin\AcademicProgramController::class);

            // Password Management
            Route::prefix('password-management')->name('password-management.')->group(function () {
                Route::get('/', [App\Http\Controllers\Admin\PasswordManagementController::class, 'index'])->name('index');
                Route::get('/bulk-reset', [App\Http\Controllers\Admin\PasswordManagementController::class, 'bulkResetForm'])->name('bulk-reset');
                Route::post('/bulk-reset', [App\Http\Controllers\Admin\PasswordManagementController::class, 'processBulkReset'])->name('bulk-reset.process');
                Route::get('/history', [App\Http\Controllers\Admin\PasswordManagementController::class, 'history'])->name('history');
                Route::get('/{member}/reset', [App\Http\Controllers\Admin\PasswordManagementController::class, 'resetIndividual'])->name('reset-individual');
                Route::post('/{member}/reset', [App\Http\Controllers\Admin\PasswordManagementController::class, 'processIndividualReset'])->name('reset-individual.process');
            });
        });

        // Redirect old admin/programs to admin/event-programs
        Route::redirect('/admin/programs', '/admin/event-programs', 301);

        // Admin Event Programs Management Routes (Renamed to avoid conflict with Academic Programs)
        Route::prefix('admin/event-programs')->name('admin.event-programs.')->middleware(['auth', 'admin'])->group(function () {
            Route::get('/', [App\Http\Controllers\ProgramController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\ProgramController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\ProgramController::class, 'store'])->name('store');
            Route::get('/{program}', [App\Http\Controllers\ProgramController::class, 'show'])->name('show');
            Route::get('/{program}/edit', [App\Http\Controllers\ProgramController::class, 'edit'])->name('edit');
            Route::put('/{program}', [App\Http\Controllers\ProgramController::class, 'update'])->name('update');
            Route::delete('/{program}', [App\Http\Controllers\ProgramController::class, 'destroy'])->name('destroy');
            
            // Program registrations management
            Route::get('/{program}/registrations', [App\Http\Controllers\ProgramController::class, 'registrations'])->name('registrations');
            Route::get('/{program}/registrations/export', [App\Http\Controllers\ProgramController::class, 'exportRegistrations'])->name('registrations.export');
            Route::post('/{program}/registrations/bulk-update', [App\Http\Controllers\ProgramController::class, 'bulkUpdateRegistrations'])->name('registrations.bulk-update');
            Route::get('/{program}/registrations/{registration}', [App\Http\Controllers\ProgramController::class, 'showRegistration'])->name('registrations.show');
            
            // Registration status updates
            Route::patch('/{program}/registrations/{registration}/status', [App\Http\Controllers\ProgramRegistrationController::class, 'updateStatus'])->name('registrations.update-status');
        });

        // Document Categories Management (Admin Only)
        Route::resource('document-categories', DocumentCategoryController::class);
        Route::patch('/document-categories/{documentCategory}/toggle-status', [DocumentCategoryController::class, 'toggleStatus'])->name('document-categories.toggle-status');

        // Documents Management (Admin Only)
        Route::resource('documents', DocumentController::class);
        Route::get('/documents/bulk/create', [DocumentController::class, 'bulkCreate'])->name('documents.bulk.create');
        Route::post('/documents/bulk/store', [DocumentController::class, 'bulkStore'])->name('documents.bulk.store');
        Route::patch('/documents/{document}/toggle-status', [DocumentController::class, 'toggleStatus'])->name('documents.toggle-status');
        
        // Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
               
        // Database Backup
        Route::get('/settings/backup', [SettingController::class, 'backup'])->name('settings.backup');
        Route::post('/settings/backup/create', function(\Illuminate\Http\Request $request) {
            \Log::info('Route debug info:', [
                'method' => $request->method(),
                'url' => $request->url(),
                'path' => $request->path(),
                'ajax' => $request->ajax(),
                'headers' => $request->headers->all(),
                'middleware' => Route::current()->middleware()
            ]);
            return app()->call([app(SettingController::class), 'backupDatabase'], ['request' => $request]);
        })->name('settings.backup.create');
        Route::get('/settings/backup/{filename}/download', [SettingController::class, 'downloadBackup'])->name('settings.backup.download');
        Route::delete('/settings/backup/{filename}', [SettingController::class, 'destroyBackup'])->name('settings.backup.destroy');
        
        // System Settings
        Route::get('/settings/system', [SettingController::class, 'system'])->name('settings.system');
        Route::put('/settings/system', [SettingController::class, 'updateSystem'])->name('settings.system.update');
        
        // Institution Settings
        Route::get('/settings/institution', [SettingController::class, 'institution'])->name('settings.institution');
        Route::put('/settings/institution', [SettingController::class, 'updateInstitution'])->name('settings.institution.update');
        
        // SMS Configuration (Legacy)
        Route::get('/sms-config', [\App\Http\Controllers\Admin\SmsConfigController::class, 'index'])->name('admin.sms-config');
        Route::get('/sms-config/test', [\App\Http\Controllers\Admin\SmsConfigController::class, 'test'])->name('admin.sms-config.test');
        
        // API Configuration Management
        Route::get('/api-config', [\App\Http\Controllers\Admin\ApiConfigController::class, 'index'])->name('admin.api-config');
        Route::put('/api-config/sms', [\App\Http\Controllers\Admin\ApiConfigController::class, 'updateSmsConfig'])->name('admin.api-config.sms.update');
        Route::put('/api-config/payment', [\App\Http\Controllers\Admin\ApiConfigController::class, 'updatePaymentConfig'])->name('admin.api-config.payment.update');
        Route::get('/api-config/sms/test', [\App\Http\Controllers\Admin\ApiConfigController::class, 'testSms'])->name('admin.api-config.sms.test');
        Route::get('/api-config/payment/test', [\App\Http\Controllers\Admin\ApiConfigController::class, 'testPayment'])->name('admin.api-config.payment.test');
        Route::post('/api-config/sms/send-test', [\App\Http\Controllers\Admin\ApiConfigController::class, 'sendTestSms'])->name('admin.api-config.sms.send-test');
    });
});

// Job Board Routes
Route::prefix('jobs')->name('jobs.')->group(function () {
    // Public job listings
    Route::get('/', [App\Http\Controllers\JobController::class, 'index'])->middleware('dues.paid:jobs')->name('index');
    Route::get('/{job}', [App\Http\Controllers\JobController::class, 'show'])->middleware('dues.paid:jobs')->name('show');
});

// Job Management Routes (Authenticated)
Route::middleware(['auth:web,member', 'member.first.login'])->group(function () {
    Route::get('/post-job', [App\Http\Controllers\JobController::class, 'create'])->name('jobs.create');
    Route::post('/post-job', [App\Http\Controllers\JobController::class, 'store'])->name('jobs.store');
    Route::get('/jobs/{job}/edit', [App\Http\Controllers\JobController::class, 'edit'])->name('jobs.edit');
    Route::put('/jobs/{job}', [App\Http\Controllers\JobController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{job}', [App\Http\Controllers\JobController::class, 'destroy'])->name('jobs.destroy');
    Route::post('/jobs/{job}/toggle-status', [App\Http\Controllers\JobController::class, 'toggleStatus'])->name('jobs.toggle-status');
    Route::post('/jobs/{job}/apply', [App\Http\Controllers\JobController::class, 'apply'])->middleware('dues.paid:jobs')->name('jobs.apply');
    Route::get('/my-job-applications', [App\Http\Controllers\JobController::class, 'myApplications'])->name('jobs.my-applications');
    Route::get('/my-posted-jobs', [App\Http\Controllers\JobController::class, 'myJobs'])->name('jobs.my-jobs');
});

// Mentorship Routes
Route::prefix('mentorship')->name('mentorship.')->middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\MentorshipController::class, 'index'])->name('index');
    Route::get('/mentors', [App\Http\Controllers\MentorshipController::class, 'mentors'])->name('mentors');
    Route::get('/statistics', [App\Http\Controllers\MentorshipController::class, 'statistics'])->name('statistics');
    Route::post('/request/{mentor}', [App\Http\Controllers\MentorshipController::class, 'requestMentorship'])->name('request');
    Route::post('/{mentorship}/respond', [App\Http\Controllers\MentorshipController::class, 'respondToRequest'])->name('respond');
    Route::get('/{mentorship}', [App\Http\Controllers\MentorshipController::class, 'show'])->name('show');
    Route::put('/{mentorship}', [App\Http\Controllers\MentorshipController::class, 'update'])->name('update');
    Route::post('/{mentorship}/complete', [App\Http\Controllers\MentorshipController::class, 'complete'])->name('complete');
    Route::post('/{mentorship}/cancel', [App\Http\Controllers\MentorshipController::class, 'cancel'])->name('cancel');
});

// Test Email Routes (Remove in production)
Route::middleware('auth')->prefix('test-email')->group(function () {
    Route::get('/registration/{alumni}', function($alumni) {
        $alumniRecord = App\Models\Member::findOrFail($alumni);
        
        \Mail::send('emails.alumni-registration-success', ['alumni' => $alumniRecord], function ($message) use ($alumniRecord) {
            $message->to($alumniRecord->email, $alumniRecord->first_name . ' ' . $alumniRecord->last_name)
                    ->subject('TEST - Registration Successful - USTED Alumni');
        });
        
        return 'Registration email sent to ' . $alumniRecord->email;
    })->name('test.email.registration');
    
    Route::get('/approval/{alumni}', function($alumni) {
        $alumniRecord = App\Models\Member::findOrFail($alumni);
        $totalAlumni = App\Models\Member::where('is_verified', true)->count();
        
        \Mail::send('emails.alumni-registration-approved', [
            'alumni' => $alumniRecord,
            'totalAlumni' => $totalAlumni
        ], function ($message) use ($alumniRecord) {
            $message->to($alumniRecord->email, $alumniRecord->first_name . ' ' . $alumniRecord->last_name)
                    ->subject('TEST - Account Approved - USTED Alumni');
        });
        
        return 'Approval email sent to ' . $alumniRecord->email;
    })->name('test.email.approval');
    
    Route::get('/birthday/{alumni}', function($alumni) {
        $alumniRecord = App\Models\Member::findOrFail($alumni);
        $totalAlumni = App\Models\Member::where('is_verified', true)->count();
        
        \Mail::send('emails.alumni-birthday', [
            'alumni' => $alumniRecord,
            'totalAlumni' => $totalAlumni
        ], function ($message) use ($alumniRecord) {
            $message->to($alumniRecord->email, $alumniRecord->first_name . ' ' . $alumniRecord->last_name)
                    ->subject('TEST - 🎉 Happy Birthday from USTED Alumni! 🎂');
        });
        
        return 'Birthday email sent to ' . $alumniRecord->email;
    })->name('test.email.birthday');
});


// ---------------------------------------------------------------------------
// Alumni dues: public signed pay link, Speso webhook, admin management
// ---------------------------------------------------------------------------
Route::get('/dues/pay/{invoice}', [\App\Http\Controllers\DuesPayController::class, 'show'])->middleware(['signed', 'throttle:60,1'])->name('dues.pay');
Route::post('/dues/pay/{invoice}', [\App\Http\Controllers\DuesPayController::class, 'pay'])->middleware(['signed', 'throttle:6,1'])->name('dues.pay.submit');
Route::get('/dues/pay/{invoice}/status', [\App\Http\Controllers\DuesPayController::class, 'status'])->middleware(['signed', 'throttle:60,1'])->name('dues.pay.status');
Route::post('/webhooks/speso', \App\Http\Controllers\Webhooks\SpesoWebhookController::class)->middleware('throttle:120,1')->name('webhooks.speso');

Route::middleware(['auth', 'admin'])->prefix('admin/dues')->name('admin.dues.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DuesController::class, 'index'])->name('index');
    Route::get('/report', [\App\Http\Controllers\Admin\DuesController::class, 'report'])->name('report');
    Route::get('/paid', [\App\Http\Controllers\Admin\DuesController::class, 'paid'])->name('paid');
    Route::get('/attempts', [\App\Http\Controllers\Admin\DuesController::class, 'attempts'])->name('attempts');
    Route::get('/awaiting', [\App\Http\Controllers\Admin\DuesController::class, 'awaiting'])->name('awaiting');
    Route::post('/awaiting/remind-all', [\App\Http\Controllers\Admin\DuesController::class, 'remindAllActivation'])->middleware('throttle:3,1')->name('awaiting.remind-all');
    Route::post('/awaiting/{member}/remind', [\App\Http\Controllers\Admin\DuesController::class, 'remindActivation'])->middleware('throttle:30,1')->name('awaiting.remind');
    Route::post('/plans', [\App\Http\Controllers\Admin\DuesController::class, 'storePlan'])->name('plans.store');
    Route::put('/plans/{plan}', [\App\Http\Controllers\Admin\DuesController::class, 'updatePlan'])->name('plans.update');
    Route::delete('/plans/{plan}', [\App\Http\Controllers\Admin\DuesController::class, 'destroyPlan'])->name('plans.destroy');
    Route::post('/plans/{plan}/send', [\App\Http\Controllers\Admin\DuesController::class, 'sendNow'])->middleware('throttle:6,1')->name('plans.send');
    Route::post('/invoices/{invoice}/resend', [\App\Http\Controllers\Admin\DuesController::class, 'resend'])->middleware('throttle:30,1')->name('invoices.resend');
    Route::post('/invoices/{invoice}/cancel', [\App\Http\Controllers\Admin\DuesController::class, 'cancel'])->name('invoices.cancel');
});

// Send an announcement / job opportunity to alumni (admin only)
Route::middleware(['auth', 'admin', 'throttle:6,1'])->group(function () {
    Route::post('/announcements/{announcement}/send', [\App\Http\Controllers\AnnouncementController::class, 'sendNotifications'])->name('announcements.send');
    Route::post('/jobs/{job}/broadcast', [\App\Http\Controllers\JobController::class, 'broadcast'])->name('jobs.broadcast');
});

// Yearly report + performance indicators (admin only)
Route::get('/admin/reports/yearly', [\App\Http\Controllers\Admin\YearlyReportController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.reports.yearly');

// Website content (home page tiles and stories), admin only
Route::middleware(['auth', 'admin'])->prefix('admin/website')->name('admin.')->group(function () {
    Route::resource('stories', \App\Http\Controllers\Admin\StoryController::class)->except('show');
    Route::resource('slides', \App\Http\Controllers\Admin\HomeSlideController::class)->except('show');
    Route::resource('tiles', \App\Http\Controllers\Admin\HomeTileController::class)->except('show');
});
