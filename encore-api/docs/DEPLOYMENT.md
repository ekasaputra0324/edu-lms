# Deployment Guide - Encore API

## 🚀 Production Deployment

### Pre-deployment Checklist

- [ ] Database backup completed
- [ ] Environment variables configured
- [ ] SSL certificates ready
- [ ] Stripe webhook endpoints configured
- [ ] Storage permissions set correctly

### Environment Configuration

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=encore_api
DB_USERNAME=your-db-user
DB_PASSWORD=your-secure-password

# Stripe (Production Keys)
STRIPE_PUBLIC_KEY=pk_live_your_live_public_key
STRIPE_SECRET_KEY=sk_live_your_live_secret_key
STRIPE_WEBHOOK_SECRET=whsec_your_live_webhook_secret

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
```

### Deployment Steps

1. **Upload Files**
   ```bash
   # Using Git
   git clone https://github.com/encoredevteam/encore-api.git
   cd encore-api
   git checkout main
   ```

2. **Install Dependencies**
   ```bash
   composer install --optimize-autoloader --no-dev
   npm install --production
   npm run build
   ```

3. **Configure Environment**
   ```bash
   cp .env.example .env
   # Edit .env dengan production values
   php artisan key:generate
   php artisan jwt:secret
   ```

4. **Database Setup**
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   ```

5. **Optimize Application**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan storage:link
   ```

6. **Set Permissions**
   ```bash
   chmod -R 775 storage bootstrap/cache
   chown -R www-data:www-data storage bootstrap/cache
   ```

### Server Configuration

#### Apache Virtual Host

```apache
<VirtualHost *:80>
    ServerName your-domain.com
    DocumentRoot /path/to/encore-api/public
    
    <Directory /path/to/encore-api/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    # SSL Redirect
    Redirect permanent / https://your-domain.com/
</VirtualHost>

<VirtualHost *:443>
    ServerName your-domain.com
    DocumentRoot /path/to/encore-api/public
    
    SSLEngine on
    SSLCertificateFile /path/to/cert.pem
    SSLCertificateKeyFile /path/to/private.key
    
    <Directory /path/to/encore-api/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx Configuration

```nginx
server {
    listen 80;
    server_name your-domain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl;
    server_name your-domain.com;
    root /path/to/encore-api/public;
    index index.php;

    ssl_certificate /path/to/cert.pem;
    ssl_certificate_key /path/to/private.key;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### Process Management

#### Supervisor Configuration

```ini
[program:encore-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/encore-api/artisan queue:work --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/encore-api/storage/logs/queue.log

[program:encore-reverb]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/encore-api/artisan reverb:start
autostart=true
autorestart=true
user=www-data
numprocs=1
redirect_stderr=true
stdout_logfile=/path/to/encore-api/storage/logs/reverb.log
```

### Monitoring

```bash
# Check application status
php artisan about

# Monitor logs
tail -f storage/logs/laravel.log

# Check queue status
php artisan queue:monitor
```

## 🔄 Maintenance

### Regular Tasks

```bash
# Clear expired sessions
php artisan session:gc

# Optimize application
php artisan optimize

# Update dependencies
composer update
npm update
```

### Backup

```bash
# Database backup
mysqldump -u username -p encore_api > backup_$(date +%Y%m%d).sql

# File backup
tar -czf storage_backup_$(date +%Y%m%d).tar.gz storage/
```
