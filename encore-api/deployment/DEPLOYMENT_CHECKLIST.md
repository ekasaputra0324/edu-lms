# 🚀 Encore API - Production Deployment Checklist

## Pre-Deployment

### 1. Server Requirements
- [ ] Ubuntu 20.04 LTS or higher
- [ ] PHP 8.2+
- [ ] Composer 2.x
- [ ] Node.js 18+ & NPM
- [ ] MySQL 8.0+
- [ ] Nginx
- [ ] Supervisor
- [ ] SSL Certificate (Let's Encrypt)

### 2. Local Preparation
- [ ] All code committed to Git
- [ ] `.env.example` updated with all required variables
- [ ] Database migrations tested
- [ ] Assets built: `npm run build`
- [ ] Tests passing (if any)

---

## Deployment Steps

### Step 1: Upload Code to Server
```bash
# SSH to server
ssh user@your-server-ip

# Clone repository
cd /var/www
sudo git clone https://github.com/your-repo/encore-api.git
sudo chown -R www-data:www-data encore-api
cd encore-api
```

### Step 2: Install Dependencies
```bash
# PHP dependencies
composer install --optimize-autoloader --no-dev

# Node dependencies
npm ci

# Build assets
npm run build
```

### Step 3: Environment Configuration
```bash
# Copy .env
cp .env.example .env

# Edit .env
nano .env
```

**Update these values in `.env`:**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_HOST=your-db-host
DB_DATABASE=your-db-name
DB_USERNAME=your-db-user
DB_PASSWORD=your-secure-password

REVERB_HOST=yourdomain.com
REVERB_PORT=443
REVERB_SCHEME=https

VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"

# Generate new keys for production
php artisan key:generate
php artisan jwt:secret
```

### Step 4: Database Setup
```bash
# Run migrations
php artisan migrate --force

# (Optional) Seed data if needed
php artisan db:seed --force
```

### Step 5: Permissions
```bash
sudo chown -R www-data:www-data /var/www/encore-api
sudo chmod -R 775 /var/www/encore-api/storage
sudo chmod -R 775 /var/www/encore-api/bootstrap/cache
```

### Step 6: Optimize Laravel
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

### Step 7: Setup Nginx
```bash
# Copy Nginx config
sudo cp deployment/nginx/encore-api.conf /etc/nginx/sites-available/encore-api

# Edit and update domain name
sudo nano /etc/nginx/sites-available/encore-api
# Replace 'yourdomain.com' with your actual domain

# Enable site
sudo ln -s /etc/nginx/sites-available/encore-api /etc/nginx/sites-enabled/

# Test Nginx config
sudo nginx -t

# Reload Nginx
sudo systemctl reload nginx
```

### Step 8: Setup SSL (Let's Encrypt)
```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Get SSL certificate
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com

# Auto-renewal is enabled by default
```

### Step 9: Setup All Background Services (ONE COMMAND!)
```bash
# This will setup Scheduler, Queue, and Reverb
sudo bash deployment/setup-production.sh
```

**Wait for the script to finish, then verify:**
```bash
sudo supervisorctl status
```

**Expected output:**
```
encore-scheduler    RUNNING   pid 12345, uptime 0:00:10
encore-queue:encore-queue_00   RUNNING   pid 12346, uptime 0:00:10
encore-queue:encore-queue_01   RUNNING   pid 12347, uptime 0:00:10
encore-reverb       RUNNING   pid 12348, uptime 0:00:10
```

---

## Post-Deployment Verification

### 1. Test Web Application
- [ ] Visit https://yourdomain.com
- [ ] Login works
- [ ] Dashboard loads
- [ ] No console errors

### 2. Test WebSocket Realtime
- [ ] Open chat page
- [ ] Open browser console (F12)
- [ ] Should see: `[Echo] WebSocket connecting to: yourdomain.com:443`
- [ ] Send a test message
- [ ] Message appears instantly without refresh

### 3. Test Scheduled Tasks
```bash
# Check scheduler logs
sudo tail -f /var/log/supervisor/encore-scheduler.log

# You should see tasks running at their scheduled times
```

### 4. Test Queue Workers
```bash
# Check queue logs
sudo tail -f /var/log/supervisor/encore-queue.log

# Trigger a job (e.g., send email) and verify it processes
```

### 5. Monitor All Services
```bash
# View all logs
sudo tail -f /var/log/supervisor/encore-*.log

# Check Nginx access logs
sudo tail -f /var/log/nginx/encore-api-access.log

# Check Nginx error logs
sudo tail -f /var/log/nginx/encore-api-error.log
```

---

## Common Issues & Solutions

### Issue: Reverb WebSocket not connecting
**Solution:**
1. Check Reverb is running: `sudo supervisorctl status encore-reverb`
2. Check Nginx proxy config for `/app` location
3. Test direct connection: `wscat -c ws://127.0.0.1:8080/app/your-app-key`

### Issue: Scheduled tasks not running
**Solution:**
1. Check scheduler status: `sudo supervisorctl status encore-scheduler`
2. View logs: `sudo tail -f /var/log/supervisor/encore-scheduler.log`
3. Manually test: `php artisan schedule:run`

### Issue: Queue jobs not processing
**Solution:**
1. Check queue status: `sudo supervisorctl status encore-queue:*`
2. View logs: `sudo tail -f /var/log/supervisor/encore-queue.log`
3. Check `.env`: `QUEUE_CONNECTION=database` or `redis`

### Issue: 500 Internal Server Error
**Solution:**
1. Check Laravel logs: `tail -f storage/logs/laravel.log`
2. Check permissions: `sudo chown -R www-data:www-data storage bootstrap/cache`
3. Clear caches: `php artisan cache:clear && php artisan config:clear`

---

## Maintenance Commands

### Update Code
```bash
cd /var/www/encore-api
git pull origin main
composer install --no-dev
npm ci && npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo supervisorctl restart encore-queue:*
```

### Restart All Services
```bash
sudo supervisorctl restart encore-scheduler encore-queue:* encore-reverb
```

### View Logs
```bash
# Application logs
tail -f storage/logs/laravel.log

# Supervisor logs
sudo tail -f /var/log/supervisor/encore-*.log

# Nginx logs
sudo tail -f /var/log/nginx/encore-api-*.log
```

### Clear Caches
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

## Monitoring Checklist (Daily/Weekly)

- [ ] Check disk space: `df -h`
- [ ] Check service status: `sudo supervisorctl status`
- [ ] Review error logs: `tail storage/logs/laravel.log`
- [ ] Monitor server resources: `htop`
- [ ] Check SSL expiry: `sudo certbot certificates`
- [ ] Review failed queue jobs: `php artisan queue:failed`

---

## 🎉 Deployment Complete!

Your Encore API is now running in production with:

✅ **Auto-restart services** - All services restart automatically on failure
✅ **Scheduled tasks** - Running all cron jobs (monthly payments, expired schedules, etc.)
✅ **Queue workers** - Processing background jobs
✅ **WebSocket** - Realtime chat working
✅ **SSL enabled** - Secure HTTPS connection
✅ **Optimized** - Laravel caches enabled for performance

**Everything runs forever with ONE command:**
```bash
sudo supervisorctl status
```

Need help? Check logs:
```bash
sudo tail -f /var/log/supervisor/encore-*.log
```

---

**Made with ❤️ for Encore Creative Center**
