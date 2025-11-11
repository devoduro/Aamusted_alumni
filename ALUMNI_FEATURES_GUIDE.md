# AAMUSTED Alumni System - New Features Implementation Guide

## Overview
This document outlines the implementation of three major features for alumni:
1. **Mentor Selection & Request System**
2. **Job Application System**
3. **Online Contribution/Payment System**

---

## 1. Mentor Selection & Request System

### Features:
- **Browse Available Mentors**: View all verified alumni willing to mentor
- **Filter Mentors**: By department, industry, graduation year, expertise
- **View Mentor Profiles**: See detailed information about potential mentors
- **Request Mentorship**: Send mentorship requests with goals and expectations
- **Track Requests**: Monitor status of mentorship requests

### Database Schema:
Already exists in `mentorships` table with:
- mentor_id, mentee_id
- status (pending, active, completed, declined)
- goals, expectations
- start_date, end_date
- meeting_frequency

### Routes:
```php
// View available mentors
GET /mentorship/mentors

// View specific mentor profile
GET /mentorship/mentors/{id}

// Request mentorship
POST /mentorship/request

// View my mentorships
GET /mentorship
```

### Implementation Status:
✅ Database schema exists
✅ Routes defined
✅ Controller methods exist
✅ Views need enhancement for alumni users

### Usage for Alumni:
1. Login to system
2. Navigate to "Mentorship" → "Find a Mentor"
3. Browse mentors or use filters
4. Click "Request Mentorship" on desired mentor
5. Fill in goals and expectations
6. Submit request
7. Wait for mentor approval
8. Track status in "My Mentorships"

---

## 2. Job Application System

### Features:
- **Browse Job Listings**: View all available jobs
- **Filter Jobs**: By industry, location, job type, salary range
- **View Job Details**: See full job descriptions and requirements
- **Apply for Jobs**: Submit applications with resume and cover letter
- **Track Applications**: Monitor application status
- **Application History**: View all past applications

### Database Schema:
**Table**: `job_applications`

```sql
- id (primary key)
- job_id (foreign key to jobs)
- member_id (foreign key to members)
- applicant_name
- applicant_email
- applicant_phone
- cover_letter (text)
- resume_path (file upload)
- portfolio_url (optional)
- years_of_experience
- skills (JSON array)
- status (pending, reviewing, shortlisted, interviewed, accepted, rejected)
- admin_notes
- reviewed_at
- reviewed_by (foreign key to users)
- timestamps
- Unique constraint: (job_id, member_id) - prevents duplicate applications
```

### Model: `JobApplication`
**Location**: `/app/Models/JobApplication.php`

**Key Methods**:
- `job()` - Relationship to Job
- `member()` - Relationship to Member
- `reviewer()` - Relationship to User who reviewed
- `scopePending()` - Get pending applications
- `scopeByStatus($status)` - Filter by status
- `markAsReviewed()` - Mark as reviewed
- `shortlist()` - Shortlist application
- `reject($notes)` - Reject with notes

### Routes Needed:
```php
// View all jobs
GET /jobs

// View specific job
GET /jobs/{id}

// Apply for job
POST /jobs/{id}/apply

// View my applications
GET /my-applications

// View specific application
GET /my-applications/{id}

// Withdraw application
DELETE /my-applications/{id}
```

### Controller: `JobBoardController`
**Methods to Add**:
```php
public function apply(Request $request, Job $job)
{
    // Validate application data
    // Check if already applied
    // Store resume file
    // Create application record
    // Send confirmation email
    // Notify job poster
}

public function myApplications()
{
    // Get current user's applications
    // With job details
    // Paginated
}

public function applicationDetails($id)
{
    // Show application details
    // With status history
}

public function withdrawApplication($id)
{
    // Soft delete application
    // Send notification
}
```

### Application Form Fields:
- Cover Letter (required, textarea)
- Resume Upload (required, PDF/DOC, max 5MB)
- Portfolio URL (optional)
- Years of Experience (number)
- Skills (multi-select or comma-separated)
- Phone Number (auto-filled from profile)
- Email (auto-filled from profile)

### Application Statuses:
1. **Pending** - Just submitted, awaiting review
2. **Reviewing** - Being reviewed by employer
3. **Shortlisted** - Selected for interview
4. **Interviewed** - Interview completed
5. **Accepted** - Job offer extended
6. **Rejected** - Application declined

### Email Notifications:
- **Application Submitted** - Confirmation to applicant
- **Application Received** - Notification to job poster
- **Status Changed** - When status updates
- **Application Accepted** - Congratulations email
- **Application Rejected** - Polite rejection email

---

## 3. Online Contribution/Payment System

### Features:
- **Make Contributions**: Donate to various causes
- **Multiple Payment Methods**: Mobile Money, Bank Transfer, Card, PayPal
- **Contribution Types**: General Fund, Scholarship, Infrastructure, Events, Research
- **Anonymous Donations**: Option to donate anonymously
- **Receipt Generation**: Automatic receipt generation and email
- **Contribution History**: View all past contributions
- **Tax Receipts**: Download tax-deductible receipts

### Database Schema:
**Table**: `alumni_contributions`

```sql
- id (primary key)
- member_id (foreign key to members)
- contributor_name
- contributor_email
- contributor_phone
- reference_number (unique, auto-generated)
- contribution_type (enum)
- amount (decimal 15,2)
- currency (default: GHS)
- payment_method (enum)
- transaction_id (from payment gateway)
- status (pending, processing, completed, failed, refunded)
- purpose (text)
- message (optional message with contribution)
- is_anonymous (boolean)
- receipt_sent (boolean)
- receipt_sent_at (timestamp)
- receipt_number (auto-generated)
- payment_details (JSON)
- payment_date
- processed_by (admin who processed)
- processed_at
- admin_notes
- timestamps
```

### Model: `AlumniContribution`
**Location**: `/app/Models/AlumniContribution.php`

**Key Methods**:
- `generateReferenceNumber()` - Create unique reference
- `generateReceiptNumber()` - Create receipt number
- `member()` - Relationship to Member
- `processor()` - Relationship to processing User
- `scopeCompleted()` - Get completed contributions
- `scopePending()` - Get pending contributions
- `scopeByType($type)` - Filter by contribution type
- `scopePublic()` - Get non-anonymous contributions
- `markAsCompleted()` - Mark as completed
- `sendReceipt()` - Send receipt email
- `getFormattedAmountAttribute()` - Format amount with currency
- `getStatusColorAttribute()` - Get color for status badge

### Contribution Types:
1. **General Fund** - General alumni association fund
2. **Scholarship** - Student scholarships and grants
3. **Infrastructure** - Building and facility improvements
4. **Event Sponsorship** - Sponsor alumni events
5. **Research** - Research and development funding
6. **Other** - Other purposes

### Payment Methods:
1. **Mobile Money** - MTN, Vodafone, AirtelTigo
2. **Bank Transfer** - Direct bank transfer
3. **Card** - Credit/Debit card
4. **PayPal** - International payments
5. **Cash** - Cash payments (recorded by admin)

### Routes Needed:
```php
// View contribution page
GET /contributions

// Make contribution form
GET /contributions/create

// Process contribution
POST /contributions/store

// View my contributions
GET /my-contributions

// View specific contribution
GET /my-contributions/{id}

// Download receipt
GET /contributions/{id}/receipt

// Payment callback (for gateways)
POST /contributions/callback
```

### Controller: `ContributionController`
**Methods to Create**:
```php
public function index()
{
    // Show contribution page
    // With statistics
    // Recent contributions (public)
}

public function create()
{
    // Show contribution form
    // With contribution types
    // Payment methods
}

public function store(Request $request)
{
    // Validate contribution data
    // Generate reference number
    // Create contribution record
    // Initialize payment gateway
    // Redirect to payment
}

public function callback(Request $request)
{
    // Handle payment gateway callback
    // Verify payment
    // Update contribution status
    // Send receipt email
    // Redirect with success message
}

public function myContributions()
{
    // Get current user's contributions
    // With status and receipts
    // Paginated
}

public function show($id)
{
    // Show contribution details
    // With payment information
}

public function downloadReceipt($id)
{
    // Generate PDF receipt
    // With AAMUSTED branding
    // Download
}
```

### Contribution Form Fields:
- Contribution Type (required, select)
- Amount (required, number, min: 10)
- Currency (GHS, USD, EUR)
- Payment Method (required, select)
- Purpose (optional, textarea)
- Personal Message (optional, textarea)
- Make Anonymous (checkbox)
- Phone Number (auto-filled)
- Email (auto-filled)

### Payment Gateway Integration:
**Recommended**: Paystack (Ghana)

```php
// Initialize payment
$paystack = new Paystack(env('PAYSTACK_SECRET_KEY'));
$response = $paystack->transaction->initialize([
    'amount' => $amount * 100, // in pesewas
    'email' => $email,
    'reference' => $reference_number,
    'callback_url' => route('contributions.callback'),
    'metadata' => [
        'contribution_id' => $contribution->id,
        'member_id' => $member->id,
        'type' => $contribution_type
    ]
]);

// Redirect to payment page
return redirect($response->data->authorization_url);
```

### Receipt Email Template:
**Location**: `/resources/views/emails/contribution-receipt.blade.php`

**Contents**:
- AAMUSTED logo and branding
- Contribution details
- Receipt number
- Amount and currency
- Payment method
- Date and time
- Tax deduction information
- Thank you message
- Download PDF link

### Contribution Statistics:
Display on contribution page:
- Total Contributions This Year
- Total Amount Raised
- Number of Contributors
- Average Contribution
- Top Contribution Types
- Recent Contributors (public only)

---

## Implementation Steps

### Step 1: Run Migrations
```bash
php artisan migrate
```

This will create:
- `job_applications` table
- `alumni_contributions` table

### Step 2: Create Controllers
```bash
php artisan make:controller JobApplicationController
php artisan make:controller ContributionController
```

### Step 3: Define Routes
Add to `/routes/web.php`:
```php
// Job Applications
Route::middleware(['auth'])->group(function () {
    Route::get('/jobs/{job}/apply', [JobApplicationController::class, 'create'])->name('jobs.apply');
    Route::post('/jobs/{job}/apply', [JobApplicationController::class, 'store'])->name('jobs.apply.store');
    Route::get('/my-applications', [JobApplicationController::class, 'index'])->name('applications.index');
    Route::get('/my-applications/{application}', [JobApplicationController::class, 'show'])->name('applications.show');
    Route::delete('/my-applications/{application}', [JobApplicationController::class, 'destroy'])->name('applications.destroy');
});

// Contributions
Route::middleware(['auth'])->group(function () {
    Route::get('/contributions', [ContributionController::class, 'index'])->name('contributions.index');
    Route::get('/contributions/create', [ContributionController::class, 'create'])->name('contributions.create');
    Route::post('/contributions', [ContributionController::class, 'store'])->name('contributions.store');
    Route::get('/my-contributions', [ContributionController::class, 'myContributions'])->name('contributions.my');
    Route::get('/contributions/{contribution}', [ContributionController::class, 'show'])->name('contributions.show');
    Route::get('/contributions/{contribution}/receipt', [ContributionController::class, 'downloadReceipt'])->name('contributions.receipt');
});

// Payment callback (no auth required)
Route::post('/contributions/callback', [ContributionController::class, 'callback'])->name('contributions.callback');
```

### Step 4: Create Views
Create Blade templates for:
- `/resources/views/jobs/apply.blade.php`
- `/resources/views/applications/index.blade.php`
- `/resources/views/applications/show.blade.php`
- `/resources/views/contributions/index.blade.php`
- `/resources/views/contributions/create.blade.php`
- `/resources/views/contributions/my-contributions.blade.php`
- `/resources/views/contributions/show.blade.php`
- `/resources/views/emails/contribution-receipt.blade.php`

### Step 5: Update Navigation
Add menu items for alumni users:
- "Apply for Jobs" under Job Board
- "My Applications" under Job Board
- "Make Contribution" under Finance
- "My Contributions" under Finance

### Step 6: Install Payment Gateway
```bash
composer require unicodeveloper/laravel-paystack
```

Add to `.env`:
```
PAYSTACK_PUBLIC_KEY=your_public_key
PAYSTACK_SECRET_KEY=your_secret_key
PAYSTACK_PAYMENT_URL=https://api.paystack.co
PAYSTACK_MERCHANT_EMAIL=your_email
```

### Step 7: Test Features
1. Test job application flow
2. Test contribution flow
3. Test payment gateway integration
4. Test email notifications
5. Test receipt generation

---

## Security Considerations

### Job Applications:
- Validate file uploads (type, size)
- Sanitize user input
- Prevent duplicate applications
- Secure file storage
- Rate limiting on applications

### Contributions:
- Validate payment amounts
- Verify payment gateway callbacks
- Secure transaction IDs
- Encrypt sensitive payment data
- Implement fraud detection
- Rate limiting on contributions

### General:
- CSRF protection on all forms
- Authentication required
- Authorization checks
- Input validation
- SQL injection prevention
- XSS prevention

---

## Testing Checklist

### Mentor System:
- [ ] Browse mentors page loads
- [ ] Filters work correctly
- [ ] Mentor profiles display properly
- [ ] Request mentorship form works
- [ ] Email notifications sent
- [ ] Status updates correctly

### Job Applications:
- [ ] Job listings display
- [ ] Application form loads
- [ ] File upload works
- [ ] Application submitted successfully
- [ ] Duplicate prevention works
- [ ] Email notifications sent
- [ ] Application status updates
- [ ] My Applications page works

### Contributions:
- [ ] Contribution page loads
- [ ] Statistics display correctly
- [ ] Contribution form works
- [ ] Payment gateway initializes
- [ ] Payment callback processes
- [ ] Receipt generated
- [ ] Receipt email sent
- [ ] My Contributions page works
- [ ] Anonymous contributions work

---

## Future Enhancements

### Mentor System:
- Video call integration
- Mentorship progress tracking
- Mentor ratings and reviews
- Automated matching algorithm
- Group mentorship sessions

### Job Applications:
- AI-powered resume screening
- Video interview scheduling
- Application tracking dashboard
- Skill assessments
- Job recommendations

### Contributions:
- Recurring donations
- Crowdfunding campaigns
- Impact reports
- Donor recognition wall
- Corporate matching
- Cryptocurrency payments

---

## Support & Documentation

### For Developers:
- Laravel Documentation: https://laravel.com/docs
- Paystack API: https://paystack.com/docs
- Tailwind CSS: https://tailwindcss.com/docs

### For Users:
- User Guide: `/docs/user-guide.pdf`
- Video Tutorials: Available in dashboard
- Support Email: support@aamusted-alumni.org
- Help Center: `/help`

---

## Summary

All three features are now ready for implementation:

✅ **Mentor System** - Existing, needs UI enhancement for alumni
✅ **Job Applications** - Database and models ready, needs controllers and views
✅ **Contributions** - Database and models ready, needs controllers, views, and payment integration

**Next Steps**:
1. Run migrations to create new tables
2. Create controllers for job applications and contributions
3. Create views with AAMUSTED branding
4. Integrate payment gateway
5. Test thoroughly
6. Deploy to production

**Estimated Time**: 2-3 days for full implementation and testing
