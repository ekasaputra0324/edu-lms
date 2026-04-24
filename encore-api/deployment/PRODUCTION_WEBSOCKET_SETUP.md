# 🚀 Production WebSocket Setup Guide

## ❌ Problem: WebSocket 404 Not Found

Ketika test `wss://seaculinary.com/app/...` → 404 Not Found

**Root Cause:** Reverb berjalan di internal port 8080, tapi Nginx belum di-configure untuk proxy WebSocket requests ke Reverb.

---

## ✅ Solution: Configure Nginx WebSocket Proxy

### Step 1: Check Current Nginx Configuration

```bash
# Find your site configuration
sudo nano /etc/nginx/sites-available/seaculinary.com
# or
sudo nano /etc/nginx/sites-enabled/seaculinary.com
```

### Step 2: Add WebSocket Proxy Configuration

**Tambahkan kode ini INSIDE server block (sebelum closing `}`)**

```nginx
# ============================================
# WebSocket Reverse Proxy for Laravel Reverb
# ============================================

# Reverb WebSocket Upstream (OUTSIDE server block, di atas)
upstream reverb {
    server 127.0.0.1:8080;
    keepalive 32;
}

# INSIDE server block untuk SSL (port 443)
server {
    listen 443 ssl http2;
    server_name seaculinary.com www.seaculinary.com;

    # ... existing SSL config ...

    # ===== TAMBAHKAN INI =====
    # WebSocket proxy for Reverb
    location /app {
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "Upgrade";
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_pass http://reverb;

        # Timeouts for WebSocket
        proxy_read_timeout 60s;
        proxy_send_timeout 60s;
        proxy_connect_timeout 60s;

        # Disable buffering
        proxy_buffering off;
    }
    # ===== END TAMBAHAN =====

    # ... rest of your config ...
}
```

### Step 3: Test Nginx Configuration

```bash
sudo nginx -t
```

**Expected output:**
```
nginx: configuration file /etc/nginx/nginx.conf test is successful
```

### Step 4: Reload Nginx

```bash
sudo systemctl reload nginx
```

### Step 5: Verify Reverb is Running

```bash
# Check supervisor status
sudo supervisorctl status encore-reverb

# Should show:
# encore-reverb    RUNNING   pid 12345, uptime 0:10:00
```

### Step 6: Update .env for Production

```bash
cd /home/seaculinary/htdocs/seaculinary.com/encore-api-clone
nano .env
```

**Update these values:**
```env
# Broadcasting Configuration
BROADCAST_CONNECTION=reverb

# Reverb Configuration
REVERB_APP_ID=your-app-id
REVERB_APP_KEY=your-app-key
REVERB_APP_SECRET=your-app-secret
REVERB_HOST=seaculinary.com
REVERB_PORT=443
REVERB_SCHEME=https

# Vite (for frontend)
VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

### Step 7: Clear Cache & Rebuild Assets

```bash
# Clear Laravel cache
php artisan config:cache
php artisan route:cache

# Rebuild assets (if needed)
npm run build
```

### Step 8: Test WebSocket Connection

**Method 1: Using Browser Console**

1. Open https://seaculinary.com in browser
2. Open Developer Console (F12)
3. Type:
```javascript
console.log('[Echo] WebSocket connecting to:', window.location.hostname + ':443');
```

4. Login dan buka chat page
5. Harusnya lihat log:
```
[Echo] WebSocket connecting to: seaculinary.com:443
[Echo] Successfully subscribed to channel
```

**Method 2: Using wscat (on server)**

```bash
# Install wscat
npm install -g wscat

# Test WebSocket connection
wscat -c ws://127.0.0.1:8080/app/your-app-key
# Should show: connected
```

---

## 🔍 Troubleshooting

### Issue 1: Still 404 after Nginx config

**Solution:**
```bash
# Check if Reverb is running
sudo supervisorctl status encore-reverb

# If not running, start it
sudo supervisorctl start encore-reverb

# Check logs
sudo tail -f /var/log/supervisor/encore-reverb.log
```

### Issue 2: Connection refused

**Solution:**
```bash
# Test if Reverb responds on port 8080
curl http://127.0.0.1:8080

# Should return some response (not connection refused)
```

### Issue 3: WebSocket connects but no messages

**Solution:**
```bash
# Check .env configuration
cat .env | grep REVERB

# Verify frontend is using correct host
# Browser console should show:
# [Echo] WebSocket connecting to: seaculinary.com:443
# NOT localhost:8080
```

### Issue 4: SSL/WSS errors

**Solution:**
```bash
# Make sure SSL certificate is valid
sudo certbot certificates

# Check Nginx SSL config
sudo nginx -t
```

---

## ✅ Verification Checklist

- [ ] Reverb running: `sudo supervisorctl status encore-reverb`
- [ ] Nginx config updated with `/app` location
- [ ] Nginx reloaded: `sudo systemctl reload nginx`
- [ ] `.env` updated with production domain
- [ ] Cache cleared: `php artisan config:cache`
- [ ] Browser console shows connection to `seaculinary.com:443`
- [ ] Test message appears instantly without refresh

---

## 📝 Complete Nginx Example

```nginx
# /etc/nginx/sites-available/seaculinary.com

# Reverb WebSocket Upstream (OUTSIDE server block)
upstream reverb {
    server 127.0.0.1:8080;
    keepalive 32;
}

server {
    listen 443 ssl http2;
    server_name seaculinary.com www.seaculinary.com;

    # SSL Configuration
    ssl_certificate /etc/letsencrypt/live/seaculinary.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/seaculinary.com/privkey.pem;

    # Laravel Root
    root /home/seaculinary/htdocs/seaculinary.com/encore-api-clone/public;
    index index.php index.html;

    # WebSocket Proxy for Reverb
    location /app {
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "Upgrade";
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_pass http://reverb;
        proxy_read_timeout 60s;
        proxy_send_timeout 60s;
        proxy_connect_timeout 60s;
        proxy_buffering off;
    }

    # Laravel application
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # PHP-FPM
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # ... rest of config ...
}
```

---

## 🎯 Quick Command Summary

```bash
# 1. Edit Nginx config
sudo nano /etc/nginx/sites-available/seaculinary.com

# 2. Test config
sudo nginx -t

# 3. Reload Nginx
sudo systemctl reload nginx

# 4. Check Reverb status
sudo supervisorctl status encore-reverb

# 5. View Reverb logs
sudo tail -f /var/log/supervisor/encore-reverb.log

# 6. Test WebSocket
# Open browser → https://seaculinary.com → F12 console
# Should see WebSocket connection to seaculinary.com:443
```

---

## ⚠️ KESALAHAN UMUM & SOLUSI

### ❌ Masalah: Supervisor sudah jalan tapi WSS masih 404

**Diagnosis:**
```bash
# Cek apakah Reverb process running
sudo supervisorctl status encore-reverb
# Output: encore-reverb    RUNNING   pid 12345, uptime 1:23:45

# Cek apakah Reverb listening di port 8080
sudo netstat -tlnp | grep 8080
# Output: tcp  0  0 127.0.0.1:8080  0.0.0.0:*  LISTEN  12345/php

# Test internal connection
curl http://127.0.0.1:8080
# Harusnya return response, bukan "Connection refused"
```

**Root Cause:** Reverb jalan INTERNAL di 127.0.0.1:8080, tapi Nginx belum proxy WSS requests dari browser!

**Solution:**
1. Reverb server **HANYA** listen di internal port 8080 (127.0.0.1:8080)
2. Browser coba akses **wss://seaculinary.com/app/...** (port 443 HTTPS)
3. **TANPA Nginx proxy**, request WSS tidak sampai ke Reverb → 404!
4. **Nginx harus proxy** `/app` path ke `http://127.0.0.1:8080`

### ✅ Solusi Lengkap (Step by Step)

#### Step 1: Pastikan .env Production Benar

```bash
# Login ke server
ssh seaculinary@seaculinary.com

# Edit .env
cd /home/seaculinary/htdocs/seaculinary.com/encore-api-clone
nano .env
```

**Harus seperti ini:**
```env
BROADCAST_CONNECTION=reverb

REVERB_APP_ID=292553
REVERB_APP_KEY=0vhmaety8v3xik95izgb
REVERB_APP_SECRET=i75xmjlb5vkmyfqjzhwx
REVERB_HOST=seaculinary.com      # ← BUKAN "localhost"!
REVERB_PORT=443                   # ← Port HTTPS, bukan 8080!
REVERB_SCHEME=https               # ← https, bukan http!

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

**PENTING:**
- `REVERB_HOST` = domain production (seaculinary.com)
- `REVERB_PORT` = 443 (HTTPS port)
- `REVERB_SCHEME` = https

#### Step 2: Clear Laravel Cache

```bash
php artisan config:clear
php artisan config:cache
php artisan route:cache
```

#### Step 3: Edit Nginx Config

```bash
sudo nano /etc/nginx/sites-available/seaculinary.com
```

**Tambahkan `upstream` SEBELUM `server` block:**
```nginx
# TAMBAHKAN INI DI ATAS (sebelum server block)
upstream reverb {
    server 127.0.0.1:8080;
    keepalive 32;
}

server {
    listen 443 ssl http2;
    server_name seaculinary.com www.seaculinary.com;

    # ... existing SSL config ...

    # TAMBAHKAN location /app INI (sebelum location /)
    location /app {
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "Upgrade";
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_pass http://reverb;

        proxy_read_timeout 60s;
        proxy_send_timeout 60s;
        proxy_connect_timeout 60s;
        proxy_buffering off;
    }

    # ... rest of config ...
}
```

#### Step 4: Test & Reload Nginx

```bash
# Test syntax
sudo nginx -t

# Reload Nginx
sudo systemctl reload nginx

# Verify Nginx reloaded
sudo systemctl status nginx
```

#### Step 5: Restart Reverb (opsional tapi recommended)

```bash
# Restart Reverb agar pakai config baru
sudo supervisorctl restart encore-reverb

# Check status
sudo supervisorctl status encore-reverb

# Check logs
sudo tail -f /var/log/supervisor/encore-reverb.log
```

#### Step 6: Test dari Browser

1. Buka https://seaculinary.com
2. Login
3. Buka Developer Console (F12)
4. Buka tab "Network" → filter "WS" (WebSocket)
5. Harusnya muncul:
   - Request ke: `wss://seaculinary.com/app/...`
   - Status: **101 Switching Protocols** (bukan 404!)
   - Connection: **open**

---

## 🔍 Debugging Commands

```bash
# 1. Cek Reverb process
sudo supervisorctl status encore-reverb

# 2. Cek port 8080
sudo netstat -tlnp | grep 8080

# 3. Test internal connection
curl -v http://127.0.0.1:8080

# 4. Test WebSocket dari server
wscat -c ws://127.0.0.1:8080/app/0vhmaety8v3xik95izgb

# 5. Cek Nginx error log
sudo tail -f /var/log/nginx/error.log

# 6. Cek Reverb log
sudo tail -f /var/log/supervisor/encore-reverb.log

# 7. Cek apakah Nginx config include /app location
sudo nginx -T | grep -A 10 "location /app"
```

---

**Setelah semua langkah ini, WebSocket akan bekerja di production!** 🚀
