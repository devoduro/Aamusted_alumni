# AAMUSTED Alumni Database System
**AAMUSTED Old Students Association Management Platform**

A comprehensive alumni management system designed specifically for AAMUSTED (Akenten Appiah-Menka University of Skills Training and Entrepreneurial Development) Old Students Association with full Student ID integration.

## 🎓 Core Features

### Member Registration & Profiles
- **Student ID Integration**: Registration requires unique Student ID (Index Number/Matriculation Number)
- **Comprehensive Profiles**: Full Name, Student ID, Graduation Year, Course/Department, Hall/Hostel/Residence
- **Professional Information**: Current Occupation, Employer, Contact Details, Social Media handles
- **Admin Verification**: Cross-verification against official AAMUSTED records

### Alumni Directory & Networking
- **Advanced Search**: Filter by Name, Student ID, Program, Year, Department, Occupation, Location
- **Batch Lookup**: Quick search by graduation year
- **Networking Tools**: Connect alumni via verified Student ID
- **Professional Groups**: Department and profession-based discussions

### Events & Engagement
- **Event Management**: QR-code check-in using Student ID
- **RSVP System**: Event registration tied to alumni profiles
- **Communication Hub**: Bulk notifications (Email/SMS/WhatsApp)
- **Targeted Messaging**: Send communications to specific graduation years or departments

### Financial Management
- **Dues Tracking**: Monitor dues payment by Student ID
- **Online Payments**: MoMo, Visa/MasterCard, PayPal integration
- **Donation Campaigns**: Donor recognition tied to Student ID
- **Financial Reports**: Payment compliance and contribution analysis by batch

### Analytics & Insights
- **Dashboard Analytics**: Alumni statistics by year and department
- **Engagement Metrics**: Active vs inactive members
- **Financial Analytics**: Contribution history by Student ID
- **Career Tracking**: Alumni professional progression surveys

### Security & Access Control
- **Role-Based Access**: Super Admin, Executives, Members, Public View
- **Student ID Encryption**: Secure handling of sensitive data
- **Two-Factor Authentication**: Enhanced security for admin accounts
- **Audit Trails**: Complete activity logging

## 🚀 Special Features

### Digital Alumni ID Cards
- Auto-generated digital alumni ID with QR-code
- Linked to Student ID for authenticity
- Usable at reunions, events, and partner business discounts

### Mentorship Program
- Match mentors/mentees using Student ID, department, and graduation year
- Professional networking facilitation

### Alumni Spotlights
- Link achievements to Student ID for authenticity verification
- Success story publication system

### AAMUSTED Integration
- Sync with official AAMUSTED student database
- Student ID cross-verification to prevent fake entries
- Official record validation

## 🛠 Technical Stack
- **Framework**: Laravel 12.x
- **Database**: MySQL
- **Frontend**: Blade Templates with Bootstrap
- **Authentication**: Laravel Sanctum
- **Permissions**: Spatie Laravel Permission
- **QR Codes**: Simple QR Code Generator
- **PDF Generation**: DomPDF
- **Excel Export**: Maatwebsite Excel
- **SMS Integration**: Custom SMS Service

## 📋 Installation & Setup

1. Clone the repository
2. Install dependencies: `composer install`
3. Configure environment: Copy `.env.example` to `.env`
4. Generate application key: `php artisan key:generate`
5. Run migrations: `php artisan migrate`
6. Seed database: `php artisan db:seed`
7. Start server: `php artisan serve`

## 🔐 Default Admin Access
- Email: admin@aamusted-alumni.org
- Password: admin123 (Change immediately after first login)

## 📞 Support
For technical support or feature requests, contact the AAMUSTED Old Students Association IT Committee.
