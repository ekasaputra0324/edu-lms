# 🚀 Encore API - Quick Start Deployment

## TL;DR - Deployment dalam 3 Langkah

### 1️⃣ Setup Server & Upload Code
```bash
# Di server
cd /var/www
sudo git clone https://github.com/your-repo/encore-api.git
cd encore-api
composer install --no-dev
npm ci && npm run build
```

### 2️⃣ Configure Environment
```bash
cp .env.example .env
nano .env  # Edit sesuai production
php artisan key:generate
php artisan jwt:secret
php artisan migrate --force
```

### 3️⃣ Start Everything (ONE COMMAND!)
```bash
sudo bash deployment/setup-production.sh
```

**DONE! ✅** Semua services jalan selamanya!

---

## Yang Akan Jalan Otomatis

### 🔄 Scheduled Tasks (Cron Jobs)
Jalan otomatis tanpa perlu setup crontab manual:

| Task | Jadwal | Fungsi |
|------|--------|--------|
| **Monthly Payments** | Tanggal 1, jam 00:00 | Generate tagihan bulanan enrollment |
| **Mark Overdue** | Harian, jam 00:00 | Tandai pembayaran yang terlambat |
| **Expire Enrollments** | Harian, jam 00:10 | Nonaktifkan enrollment yang expired |
| **Expire Substitutes** | Setiap 1 menit | Expire notifikasi substitute setelah 20 menit |
| **Auto-expire Subs** | Setiap 5 menit | Expire substitute by expires_at field |
| **Close Votings** | Setiap 5 menit | Tutup voting yang expired |
| **Process Disruptions** | Setiap 5 menit | Proses schedule disruptions yang expired |

### ⚙️ Background Services
Jalan 24/7 dan auto-restart jika crash:

- **Queue Workers (2 processes)** - Proses background jobs (email, notifications, dll)
- **Reverb WebSocket** - Realtime chat & broadcasting

---

## Cara Kerja Supervisor

Supervisor akan:
- ✅ **Auto-start** semua services saat server boot
- ✅ **Auto-restart** jika service crash
- ✅ **Logging** semua output ke `/var/log/supervisor/`
- ✅ **Monitor** health semua services

---

## Command Penting

### Cek Status
```bash
sudo supervisorctl status
```

### Restart Semua
```bash
sudo supervisorctl restart all
```

### Lihat Logs
```bash
sudo tail -f /var/log/supervisor/encore-*.log
```

### Stop Semua (maintenance)
```bash
sudo supervisorctl stop all
```

### Start Semua
```bash
sudo supervisorctl start all
```

---

## Files yang Dibuat

```
deployment/
├── setup-production.sh          # ONE-COMMAND setup script
├── README.md                     # Dokumentasi lengkap
├── DEPLOYMENT_CHECKLIST.md       # Checklist step-by-step
├── QUICK_START.md                # File ini
├── supervisor/
│   ├── encore-scheduler.conf    # Config untuk scheduler
│   ├── encore-queue.conf        # Config untuk queue workers
│   └── encore-reverb.conf       # Config untuk Reverb WebSocket
└── nginx/
    └── encore-api.conf          # Nginx config dengan WebSocket proxy
```

---

## FAQ

### Q: Apakah perlu setup crontab?
**A:** TIDAK! Scheduler (`schedule:work`) sudah handle semua cron jobs.

### Q: Bagaimana jika server restart?
**A:** Semua services otomatis start kembali (autostart=true).

### Q: Apakah perlu restart service setiap deploy?
**A:** Hanya queue workers: `sudo supervisorctl restart encore-queue:*`

### Q: Dimana lihat logs?
**A:** `/var/log/supervisor/encore-*.log`

### Q: Bagaimana cara stop semua?
**A:** `sudo supervisorctl stop all`

---

## Troubleshooting

### Services tidak jalan
```bash
# Cek status
sudo supervisorctl status

# Restart
sudo supervisorctl restart all

# Lihat error logs
sudo tail -f /var/log/supervisor/encore-*.log
```

### WebSocket tidak connect
```bash
# Cek Reverb
sudo supervisorctl status encore-reverb

# Test direct connection
curl http://127.0.0.1:8080

# Check Nginx config
sudo nginx -t
```

### Scheduled tasks tidak jalan
```bash
# Lihat scheduler logs
sudo tail -f /var/log/supervisor/encore-scheduler.log

# Test manual
php artisan schedule:run
```

---

## 🎯 Production Ready!

Dengan setup ini, aplikasi kamu sudah production-ready dengan:

✅ All cron jobs running automatically
✅ Queue workers processing background jobs
✅ Realtime WebSocket for chat
✅ Auto-restart on failure
✅ Centralized logging
✅ One-command management

**Semua jalan selamanya dengan 1 command!**

```bash
sudo supervisorctl status
```

---

**Questions?** Check `deployment/README.md` for full documentation.
