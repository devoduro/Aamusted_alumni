# AAMUSTED Alumni Database System - Installation Guide

## 🚀 Quick Start

This guide will help you set up the AAMUSTED Alumni Database System on your local machine or server.

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP 8.2 or higher**
- **Composer** (PHP dependency manager)
- **Node.js & NPM** (for frontend assets)
- **MySQL 8.0 or higher**
- **Web Server** (Apache/Nginx)

## 🛠 Installation Steps

### 1. Clone the Repository

```bash
git clone <repository-url> aamusted-alumni
cd aamusted-alumni
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node Dependencies

```bash
npm install
```

### 4. Environment Configuration

```bash
# Copy the environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Configure Database

Edit the `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aamusted_alumni
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 6. Configure Mail Settings

Add your mail configuration to `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email@domain.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@aamusted-alumni.org
MAIL_FROM_NAME="AAMUSTED Alumni System"
```

### 7. Configure SMS Settings (Optional)

For SMS functionality, add your SMS provider settings:

```env
SMS_PROVIDER=mnotify
SMS_API_KEY=your_sms_api_key
SMS_SENDER_ID=AAMUSTED
```

### 8. Configure Payment Gateway (Optional)

For online payments, add Paystack configuration:

```env
PAYSTACK_PUBLIC_KEY=your_paystack_public_key
PAYSTACK_SECRET_KEY=your_paystack_secret_key
PAYSTACK_PAYMENT_URL=https://api.paystack.co
```

### 9. Run Database Migrations

```bash
# Create the database tables
php artisan migrate

# Seed the database with sample data
php artisan db:seed
```

### 10. Create Storage Links

```bash
php artisan storage:link
```

### 11. Compile Frontend Assets

```bash
# For development
npm run dev

# For production
npm run build
```

### 12. Set File Permissions

```bash
# Set proper permissions for storage and cache
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## 🔐 Default Admin Access

After seeding, you can log in with:

- **Email**: admin@aamusted-alumni.org
- **Password**: admin123

**⚠️ Important**: Change the default password immediately after first login!

## 🌐 Web Server Configuration

### Apache Configuration

Create a virtual host configuration:

```apache
<VirtualHost *:80>
    ServerName aamusted-alumni.local
    DocumentRoot /path/to/aamusted-alumni/public
    
    <Directory /path/to/aamusted-alumni/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/aamusted-alumni_error.log
    CustomLog ${APACHE_LOG_DIR}/aamusted-alumni_access.log combined
</VirtualHost>
```

### Nginx Configuration

```nginx
server {
    listen 80;
    server_name aamusted-alumni.local;
    root /path/to/aamusted-alumni/public;
    
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    
    index index.php;
    
    charset utf-8;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }
    
    error_page 404 /index.php;
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## 🔧 Additional Configuration

### Queue Configuration (Recommended)

For better performance, set up queue workers:

```bash
# Install supervisor (Ubuntu/Debian)
sudo apt-get install supervisor

# Create supervisor configuration
sudo nano /etc/supervisor/conf.d/aamusted-alumni-worker.conf
```

Add the following configuration:

```ini
[program:aamusted-alumni-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/aamusted-alumni/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/aamusted-alumni/storage/logs/worker.log
stopwaitsecs=3600
```

### Cron Jobs

Add the following to your crontab for scheduled tasks:

```bash
# Edit crontab
crontab -e

# Add this line
* * * * * cd /path/to/aamusted-alumni && php artisan schedule:run >> /dev/null 2>&1
```

### SSL Certificate (Production)

For production, set up SSL using Let's Encrypt:

```bash
# Install Certbot
sudo apt-get install certbot python3-certbot-apache

# Generate certificate
sudo certbot --apache -d your-domain.com
```

## 🧪 Testing the Installation

1. **Access the Application**
   - Open your browser and navigate to your configured domain
   - You should see the alumni directory homepage

2. **Test Admin Login**
   - Go to `/login`
   - Use the default admin credentials
   - Access the admin dashboard

3. **Test Alumni Registration**
   - Go to `/alumni/register`
   - Fill out the registration form
   - Verify the registration process

4. **Test Core Features**
   - Alumni directory search and filtering
   - Job board functionality
   - Mentorship system
   - Analytics dashboard (admin only)

## 🐛 Troubleshooting

### Common Issues

1. **Permission Errors**
   ```bash
   sudo chown -R www-data:www-data storage bootstrap/cache
   sudo chmod -R 775 storage bootstrap/cache
   ```

2. **Database Connection Issues**
   - Verify database credentials in `.env`
   - Ensure MySQL service is running
   - Check firewall settings

3. **Composer Dependencies**
   ```bash
   composer install --no-dev --optimize-autoloader
   ```

4. **Clear Cache**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   php artisan route:clear
   php artisan view:clear
   ```

### Log Files

Check these log files for debugging:

- **Application Logs**: `storage/logs/laravel.log`
- **Web Server Logs**: Check your web server's error logs
- **Database Logs**: Check MySQL error logs

## 📞 Support

For technical support or issues:

1. Check the application logs
2. Review this installation guide
3. Contact the AAMUSTED Old Students Association IT Committee

## 🔄 Updates and Maintenance

### Regular Maintenance

```bash
# Update dependencies
composer update
npm update

# Clear and rebuild cache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

### Backup Strategy

Set up regular backups:

1. **Database Backup**
   ```bash
   mysqldump -u username -p aamusted_alumni > backup_$(date +%Y%m%d).sql
   ```

2. **File Backup**
   ```bash
   tar -czf aamusted_alumni_files_$(date +%Y%m%d).tar.gz /path/to/aamusted-alumni
   ```

## 🎉 Congratulations!

Your AAMUSTED Alumni Database System is now ready to use! 

The system includes:
- ✅ Alumni registration and verification
- ✅ Student ID integration
- ✅ Alumni directory with advanced search
- ✅ Mentorship matching system
- ✅ Job board for career opportunities
- ✅ Event management with QR code check-in
- ✅ Financial management (dues and donations)
- ✅ Analytics and reporting dashboard
- ✅ Digital alumni ID cards
- ✅ SMS and email communication tools

Enjoy managing your alumni community! 🎓
