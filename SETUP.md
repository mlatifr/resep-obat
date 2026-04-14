# 🚀 Setup & Deployment Guide

## Quick Start (5 minutes)

### Prerequisites Check
```bash
# Check PHP version (minimum 8.3)
php -v
# Output should show: PHP 8.3.x

# Check Composer installed
composer --version

# Check Node.js installed (minimum 18)
node --version
npm --version

# Check MySQL running
mysql -u root -p -e "SELECT VERSION();"
```

### Step-by-Step Installation

```bash
# 1. Clone repository
git clone <your-repo-url>
cd resep-obat

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env

# 4. Generate key
php artisan key:generate

# 5. Create database
mysql -u root -p -e "CREATE DATABASE resep_obat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 6. Run migrations & seed
php artisan migrate --seed

# 7. Build front-end
npm run build

# 8. Start server
php artisan serve

# 9. In another terminal, start npm watcher
npm run dev

# 10. Open browser
open http://localhost:8000
```

## ✅ Verification Checklist

### Database Setup
- [ ] MySQL database `resep_obat` dibuat
- [ ] Hit `php artisan migrate --seed` tanpa error
- [ ] Jalankan: `php artisan tinker --execute "\App\Models\User::count()"` → Result: 2
- [ ] Jalankan: `php artisan tinker --execute "\App\Models\Patient::count()"` → Result: 3
- [ ] All tables visible di database

### Application Ready
- [ ] `php artisan serve` berjalan tanpa error
- [ ] Access http://localhost:8000 tanpa 500 error
- [ ] Login dengan doctor@example.com / password berhasil
- [ ] Login dengan pharmacist@example.com / password berhasil
- [ ] Dashboard menampilkan data dengan benar
- [ ] npm assets ter-build dengan sempurna (`public/build/manifest.json` exists)

### Features Verification

#### Doctor Features
- [ ] Can create new patient (click "+ Tambah Pasien")
- [ ] Can create examination (click "+ Buat Pemeriksaan Baru")
- [ ] Can fill vital signs data
- [ ] Can upload file (PDF/Image)
- [ ] Can create prescription with multiple medicines
- [ ] Can edit prescription (before served)
- [ ] Can view examination history

#### Pharmacist Features  
- [ ] Can view pending prescriptions on dashboard
- [ ] Can view prescription details with medicine list
- [ ] Can serve prescription (status change)
- [ ] Can process payment (select payment method)
- [ ] Can complete payment
- [ ] Can download PDF receipt
- [ ] Can view payment history

### API Integration
- [ ] API token cached successfully: `Cache::get('medicine_api_token')`
- [ ] Medicine list loads from API (if authenticated)
- [ ] Prices calculated correctly based on exam date
- [ ] Error handling works when API unavailable

### Audit & Security
- [ ] Audit logs created for each action
- [ ] Only doctors can access doctor routes (try with pharmacist account)
- [ ] Only pharmacists can access pharmacist routes
- [ ] CSRF tokens present on all forms
- [ ] File upload restricted to valid file types
- [ ] Backend validation working (try invalid inputs)

### Performance
- [ ] Page loads complete in < 2 seconds
- [ ] Database queries optimized (use `php artisan query:log` in dev)
- [ ] Assets are minified and cached (`npm run build`)
- [ ] No 404 errors for static assets

## 🔧 Troubleshooting

### Database Connection Error
```
Error: SQLSTATE[HY000] [2002] Connection refused

Solution:
1. Check MySQL is running: `mysql -u root -p -e "SELECT 1"`
2. Update .env with correct credentials
3. Verify DB_HOST is localhost or 127.0.0.1
```

### Permission Denied on Storage/Bootstrap
```
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

### npm Assets Not Loading
```
# Clear assets and rebuild
rm -rf node_modules/
npm install
npm run build

# Clear Laravel cache
php artisan cache:clear
php artisan view:clear
```

### API Connection Failed
```bash
# Test API connectivity
curl -X POST http://recruitment.rsdeltasurya.com/api/v1/auth \
  -H "Content-Type: application/json" \
  -d '{"email":"your-email@example.com","password":"08xxxxxxxxx"}'

# Check logs
tail -f storage/logs/laravel.log
```

### PHP Memory Limit
```bash
# If getting "Allowed memory size" error:
php -d memory_limit=-1 artisan migrate
```

## 📦 Production Deployment

### Environment Setup
```bash
# Update .env for production
APP_ENV=production
APP_DEBUG=false
CACHE_STORE=redis  # if using Redis
SESSION_DRIVER=database
```

### Pre-deployment Commands
```bash
# Install production dependencies
composer install --optimize-autoloader --no-dev

# Build frontend assets
npm run build

# Clear and cache all configs
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Migrate on production
php artisan migrate --force

# Link public storage (if using file uploads)
php artisan storage:link
```

### Web Server Configuration

#### Nginx
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/resep-obat/public;
    
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

#### Apache
```apache
<VirtualHost *:80>
    ServerName your-domain.com
    DocumentRoot /path/to/resep-obat/public
    
    <Directory /path/to/resep-obat/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
        
        <IfModule mod_rewrite.c>
            RewriteEngine On
            RewriteBase /
            RewriteCond %{REQUEST_FILENAME} !-f
            RewriteCond %{REQUEST_FILENAME} !-d
            RewriteRule ^ index.php [QSA,L]
        </IfModule>
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```

### SSL Certificate (Recommended)
```bash
# Using Let's Encrypt with Certbot
sudo certbot certonly --standalone -d your-domain.com

# Update Nginx/Apache to use HTTPS
```

### Database Backup
```bash
# Regular backup script
mysqldump -u root -p resep_obat > backup_$(date +%Y%m%d).sql

# Automated daily backup
0 2 * * * mysqldump -u root -p resep_obat > /backups/resep_obat_$(date +\%Y\%m\%d).sql
```

## 📊 Monitoring

### Check Application Health
```bash
# Health check endpoint
curl http://your-domain.com/up

# Monitor Laravel logs
tail -f storage/logs/laravel.log

# Database connections
php artisan tinker
>>> DB::connection()->getPdo()
```

### Performance Monitoring
```bash
# Enable query logging
php artisan config:set database.connections.mysql.log_queries true

# Check slow queries
tail -f storage/logs/laravel.log | grep "Slow query"
```

## 🔐 Security Hardening

### File Permissions
```bash
# Correct permissions
chmod 755 public/
chmod 644 public/*
chmod 755 storage/
chmod 755 bootstrap/cache/
chown -R www-data:www-data /path/to/resep-obat
```

### Environment Variables
```bash
# Ensure .env is not publicly accessible
echo "storage/ bootstrap/cache/ .env" >> .gitignore

# Secure file permissions on .env
chmod 600 .env
```

### Database Security
```bash
# Create dedicated database user
CREATE USER 'resep_obat'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON resep_obat.* TO 'resep_obat'@'localhost';
FLUSH PRIVILEGES;
```

### HTTPS Enforcement
```php
// In bootstrap/app.php or middleware
if (env('APP_ENV') === 'production') {
    URL::forceScheme('https');
}
```

## 📞 Support

If you encounter issues:

1. Check logs: `storage/logs/laravel.log`
2. Run artisan commands with verbose: `php artisan migrate -vvv`
3. Check database migrations: `php artisan migrate:status`
4. Clear all caches: `php artisan cache:clear && php artisan view:clear`

---

**Last Updated:** April 14, 2026
