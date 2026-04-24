# Encore API - Production Deployment Guide

## 🚀 Quick Start (One Command Setup)

Setelah upload code ke server production, jalankan **1 command ini**:

```bash
sudo bash deployment/setup-production.sh
```

**Done!** Semua services akan jalan otomatis dan selamanya! 🎉

---

## 📋 Yang Akan Jalan Otomatis

### 1️⃣ **Laravel Scheduler** (Cron Jobs)
Menjalankan semua scheduled tasks tanpa perlu setup crontab manual:

| Task | Frequency | Description |
|------|-----------|-------------|
| `disruptions:process-expired` | Every 5 min | Process expired schedule disruptions |
| `substitute:auto-expire` | Every 5 min | Auto-expire substitute notifications by expires_at |
| `substitute:expire-by-timeout` | Every 1 min | Expire substitute notifications after 20 min timeout |
| `enrollments:generate-monthly-payments` | Monthly (1st) | Generate monthly enrollment payments |
| `enrollments:mark-overdue-payments` | Daily | Mark overdue enrollment payments |
| `enrollments:deactivate-expired` | Daily | Deactivate expired enrollments (season ended) |
| `voting:close-expired` | Every 5 min | Close expired class votings |

### 2️⃣ **Queue Worker** (2 processes)
Menjalankan background jobs seperti:
- Sending emails
- Processing notifications
- Any queued jobs

### 3️⃣ **Reverb WebSocket Server**
Untuk realtime chat dan broadcasting events

---

## 🔧 Manual Setup (Jika Perlu)

Jika tidak bisa run script otomatis, ikuti langkah ini:

### Step 1: Install Supervisor
```bash
sudo apt update
sudo apt install supervisor
```

### Step 2: Copy Supervisor Configs
```bash
sudo cp deployment/supervisor/*.conf /etc/supervisor/conf.d/
```

### Step 3: Update Project Path
Edit semua file di `/etc/supervisor/conf.d/encore-*.conf`:
```bash
sudo nano /etc/supervisor/conf.d/encore-scheduler.conf
sudo nano /etc/supervisor/conf.d/encore-queue.conf
sudo nano /etc/supervisor/conf.d/encore-reverb.conf
```

Ganti `/var/www/encore-api` dengan path project kamu.

### Step 4: Reload & Start Services
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start encore-scheduler encore-queue:* encore-reverb
```

### Step 5: Check Status
```bash
sudo supervisorctl status
```

Output yang benar:
```
encore-scheduler    RUNNING   pid 12345, uptime 0:00:10
encore-queue:encore-queue_00   RUNNING   pid 12346, uptime 0:00:10
encore-queue:encore-queue_01   RUNNING   pid 12347, uptime 0:00:10
encore-reverb       RUNNING   pid 12348, uptime 0:00:10
```

---

## 🔍 Monitoring & Troubleshooting

### Check Service Status
```bash
sudo supervisorctl status
```

### View Logs
```bash
# Scheduler logs
sudo tail -f /var/log/supervisor/encore-scheduler.log

# Queue worker logs
sudo tail -f /var/log/supervisor/encore-queue.log

# Reverb WebSocket logs
sudo tail -f /var/log/supervisor/encore-reverb.log

# All logs combined
sudo tail -f /var/log/supervisor/encore-*.log
```

### Restart Services
```bash
# Restart specific service
sudo supervisorctl restart encore-scheduler

# Restart all queue workers
sudo supervisorctl restart encore-queue:*

# Restart all services
sudo supervisorctl restart encore-scheduler encore-queue:* encore-reverb
```

### Stop Services
```bash
sudo supervisorctl stop encore-scheduler encore-queue:* encore-reverb
```

### Start Services
```bash
sudo supervisorctl start encore-scheduler encore-queue:* encore-reverb
```

---

## 📝 Configuration Files

### Scheduler: `encore-scheduler.conf`
```ini
[program:encore-scheduler]
command=/usr/bin/php /var/www/encore-api/artisan schedule:work
autostart=true
autorestart=true
```

**Runs:** All scheduled tasks defined in `app/Console/Kernel.php`

### Queue: `encore-queue.conf`
```ini
[program:encore-queue]
command=/usr/bin/php /var/www/encore-api/artisan queue:work
numprocs=2
autostart=true
autorestart=true
```

**Runs:** 2 queue worker processes for background jobs

### Reverb: `encore-reverb.conf`
```ini
[program:encore-reverb]
command=/usr/bin/php /var/www/encore-api/artisan reverb:start
autostart=true
autorestart=true
```

**Runs:** WebSocket server on port 8080 (behind Nginx proxy)

---

## 🔐 Security Notes

1. **Services run as `www-data` user** - Tidak run sebagai root untuk security
2. **Auto-restart on failure** - Jika crash, otomatis restart
3. **Logging enabled** - Semua output tersimpan di `/var/log/supervisor/`

---

## ⚡ Quick Commands Cheatsheet

| Task | Command |
|------|---------|
| Setup everything | `sudo bash deployment/setup-production.sh` |
| Check status | `sudo supervisorctl status` |
| Restart all | `sudo supervisorctl restart all` |
| View logs | `sudo tail -f /var/log/supervisor/encore-*.log` |
| Stop all | `sudo supervisorctl stop all` |
| Start all | `sudo supervisorctl start all` |

---

## ❓ FAQ

### Q: Apakah perlu setup crontab manual?
**A:** TIDAK! Scheduler sudah handle semua cron tasks otomatis.

### Q: Bagaimana jika server restart?
**A:** Semua services otomatis start saat boot (autostart=true).

### Q: Berapa banyak queue worker yang jalan?
**A:** 2 workers (bisa diubah di `encore-queue.conf` → `numprocs`).

### Q: Bagaimana cara update code tanpa stop services?
**A:**
```bash
git pull
composer install --no-dev
php artisan migrate --force
php artisan config:cache
sudo supervisorctl restart encore-queue:*
```
Scheduler dan Reverb tidak perlu restart kecuali ada perubahan config.

### Q: Port berapa Reverb jalan?
**A:** 8080 (internal), diakses via Nginx reverse proxy di port 443.

---

## 🎯 Production Checklist

- [ ] Upload code ke server
- [ ] Set `.env` untuk production
- [ ] Run migrations: `php artisan migrate --force`
- [ ] Build assets: `npm run build`
- [ ] Setup Nginx reverse proxy untuk Reverb
- [ ] Run setup script: `sudo bash deployment/setup-production.sh`
- [ ] Check services: `sudo supervisorctl status`
- [ ] Test realtime chat dari browser
- [ ] Monitor logs: `sudo tail -f /var/log/supervisor/encore-*.log`

---

**🎉 Selamat! Aplikasi siap production dengan semua background services running forever!**
