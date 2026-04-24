# 💰 Monthly Payment - Simple Flow

**Super Simple Guide untuk Monthly Payment**

---

## 🎯 FLOW LENGKAP (STEP-BY-STEP)

### **SITUASI AWAL:**
Student John sudah enrolled di class Piano Beginner pada tanggal **10 Oktober 2025**

---

## 📅 **BULAN 1: NOVEMBER 2025**

### **📍 Tanggal 1 November 00:01 - SYSTEM AUTO RUN**

```bash
# System otomatis jalankan command ini (TIDAK PERLU MANUAL!)
php artisan enrollments:generate-monthly-payments
```

**Yang terjadi:**
- ✅ System scan semua enrollment yang active
- ✅ Create EnrollmentPayment untuk billing_month = December 2025
- ✅ Status: pending
- ✅ Due date: 1 December 2025

**Database sekarang:**
```sql
enrollment_payments:
id: 2001
enrollment_id: 501 (John's enrollment)
billing_month: 2025-12-01
due_date: 2025-12-01
amount: 150.00
status: pending
```

---

### **📍 Tanggal 15 November - PARENT BUKA APP**

#### **STEP 1: Parent Login**

```http
POST /api/login
{
  "email": "parent@example.com",
  "password": "password"
}
```

**Response:**
```json
{
  "success": true,
  "token": "eyJ0eXAiOiJKV1Qi..."
}
```

---

#### **STEP 2: App Auto-Check Pending Payments**

```http
GET /api/enrollment-payments/pending
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "payments": [
      {
        "id": 2001,
        "amount": 150.00,
        "formatted_amount": "$150.00",
        "due_date": "2025-12-01",
        "billing_month": "December 2025",
        "days_until_due": 16,
        "class": {
          "id": 5,
          "name": "Piano Beginner"
        },
        "student": {
          "id": 102,
          "name": "John Smith"
        }
      }
    ],
    "summary": {
      "total_count": 1,
      "total_amount": 150.00
    }
  }
}
```

**📱 Mobile App Display:**
```
┌────────────────────────────────────┐
│ 📋 Pending Payments                │
├────────────────────────────────────┤
│ Piano Beginner - John Smith       │
│ Due: December 01, 2025 (16 days)  │
│ Amount: $150.00                    │
│                                    │
│ [Pay Now]                          │
└────────────────────────────────────┘
```

---

### **📍 Tanggal 20 November - PARENT BAYAR**

#### **STEP 3: Get Customer ID** (If needed)

```http
GET /api/payments/customer-info
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "has_customer": true,
    "customer_id": "cus_ABC123",
    "family_id": 100
  }
}
```

---

#### **STEP 4: Create Payment Intent**

```http
POST /api/payments/create-payment-intent
Authorization: Bearer {token}
Content-Type: application/json

{
  "amount": 150.00,
  "currency": "usd",
  "payment_type": "monthly_fee",
  "payment_method": "stripe",
  "customer_id": "cus_ABC123",
  "enrollment_payment_id": 2001,
  "student_id": 102,
  "description": "Monthly payment - Piano Beginner - December 2025"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "client_secret": "pi_3ABC123_secret_XYZ789",
    "payment_record_id": 1005,
    "amount": 15000,
    "currency": "usd"
  }
}
```

---

#### **STEP 5: Complete Payment via Stripe SDK**

```dart
// Flutter/Dart
final clientSecret = response['data']['client_secret'];

await Stripe.instance.initPaymentSheet(
  paymentSheetParameters: SetupPaymentSheetParameters(
    paymentIntentClientSecret: clientSecret,
    merchantDisplayName: 'Encore Music School',
  ),
);

await Stripe.instance.presentPaymentSheet();
// ✅ Payment Success!
```

---

#### **STEP 6: Verify Payment Success**

```http
GET /api/enrollment-payments/2001
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 2001,
    "amount": 150.00,
    "status": "paid",  ← ✅ BERUBAH!
    "due_date": "2025-12-01",
    "billing_month": "December 2025",
    "payment_info": {
      "id": 1005,
      "payment_method": "stripe",
      "paid_at": "2025-11-20 15:30:00"
    }
  }
}
```

**📱 Mobile App Display:**
```
┌────────────────────────────────────┐
│ ✅ Payment Successful              │
├────────────────────────────────────┤
│ Piano Beginner - John Smith       │
│ Amount: $150.00                    │
│ Paid on: Nov 20, 2025             │
│ Status: PAID                       │
└────────────────────────────────────┘

Pending Payments: 0
```

---

## 📅 **BULAN 2: DECEMBER 2025**

### **📍 Tanggal 1 December 00:01 - SYSTEM AUTO RUN LAGI**

```bash
# System otomatis jalankan lagi (TIDAK PERLU MANUAL!)
php artisan enrollments:generate-monthly-payments
```

**Yang terjadi:**
- ✅ Generate EnrollmentPayment baru untuk billing_month = January 2026
- ✅ Status: pending
- ✅ Due date: 1 January 2026

**Database sekarang:**
```sql
enrollment_payments:
# Old payment (already paid)
id: 2001, billing_month: 2025-12-01, status: paid

# New payment (auto-generated!)
id: 2002, billing_month: 2026-01-01, status: pending, amount: 150.00
```

---

### **📍 Tanggal 15 December - PARENT BUKA APP LAGI**

```http
GET /api/enrollment-payments/pending
```

**Response:**
```json
{
  "success": true,
  "data": {
    "payments": [
      {
        "id": 2002,  ← NEW PAYMENT!
        "amount": 150.00,
        "due_date": "2026-01-01",
        "billing_month": "January 2026"
      }
    ],
    "summary": {
      "total_count": 1,
      "total_amount": 150.00
    }
  }
}
```

**Parent bayar lagi mengikuti Step 4-6 di atas.**

---

## 🔄 CYCLE BERULANG

```
Month 1 (Nov):
  Day 1: System generate untuk Dec → pending
  Day 20: Parent bayar → paid

Month 2 (Dec):
  Day 1: System generate untuk Jan → pending
  Day 20: Parent bayar → paid

Month 3 (Jan):
  Day 1: System generate untuk Feb → pending
  Day 20: Parent bayar → paid

... dan seterusnya setiap bulan
```

---

## 📋 SUMMARY API CALLS (Per Bulan)

### **Dari Sisi Parent (Mobile App):**

```
1. Login (once)
   POST /api/login

2. Check pending (dashboard load)
   GET /api/enrollment-payments/pending

3. Pay (user click Pay Now)
   POST /api/payments/create-payment-intent
   {
     "payment_type": "monthly_fee",
     "enrollment_payment_id": 2001
   }

4. Complete payment
   [Stripe SDK]

5. Verify (optional)
   GET /api/enrollment-payments/2001
```

**Total: 3-4 API calls per payment**

---

### **Dari Sisi System (Backend):**

```
1. Generate monthly (automatic via cron)
   php artisan enrollments:generate-monthly-payments
   → Run tanggal 1 setiap bulan at 00:01

2. Mark overdue (automatic via cron)
   php artisan enrollments:mark-overdue-payments
   → Run setiap hari at 00:05

3. Process payment (automatic via webhook)
   POST /api/payments/webhook
   → Triggered by Stripe after payment success
```

**Total: Fully automated, no manual intervention needed!**

---

## ⚙️ PRODUCTION SETUP (AUTOMATION)

### **❓ Pertanyaan: Apa harus manual run command setiap kali?**

### **✅ JAWABAN: TIDAK! Setup sekali, jalan otomatis selamanya!**

---


#### **STEP 1: Setup Laravel Scheduler**

**File:** `app/Console/Kernel.php`

```php
<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        // Generate monthly payments setiap tanggal 1 jam 00:01
        $schedule->command('enrollments:generate-monthly-payments')
            ->monthlyOn(1, '00:01')
            ->timezone('America/New_York');

        // Mark overdue payments setiap hari jam 00:05
        $schedule->command('enrollments:mark-overdue-payments')
            ->dailyAt('00:05')
            ->timezone('America/New_York');
    }
}
```

---

#### **STEP 2: Setup System Cron (Di Server)**

**Tambahkan ini ke crontab server:**

```bash
# Edit crontab
crontab -e

# Tambahkan baris ini:
* * * * * cd /path/to/encore-api && php artisan schedule:run >> /dev/null 2>&1
```

**Penjelasan:**
- `* * * * *` → Run setiap menit
- `schedule:run` → Laravel cek apakah ada scheduled task yang perlu dijalankan
- Laravel yang handle schedule (tanggal 1, daily, dll)

**Path Example:**
```bash
* * * * * cd /var/www/encore-api && php artisan schedule:run >> /dev/null 2>&1
```

---

#### **STEP 3: Verify Setup**

```bash
# Test apakah scheduler bekerja
php artisan schedule:list
```

**Output:**
```
┌─────────────────────────────────────────────────┬────────────┐
│ Command                                         │ Interval   │
├─────────────────────────────────────────────────┼────────────┤
│ enrollments:generate-monthly-payments           │ Monthly    │
│ enrollments:mark-overdue-payments               │ Daily      │
└─────────────────────────────────────────────────┴────────────┘
```

**Test manual:**
```bash
# Force run scheduler (for testing)
php artisan schedule:run
```

---

## 🎉 SETELAH SETUP

### **Sekarang system berjalan OTOMATIS:**

```
✅ Tanggal 1 setiap bulan jam 00:01
   → Command generate-monthly-payments OTOMATIS RUN
   → Create EnrollmentPayment baru untuk bulan depan

✅ Setiap hari jam 00:05
   → Command mark-overdue-payments OTOMATIS RUN
   → Update status pending → overdue jika lewat due_date

✅ Setiap kali payment success
   → Webhook OTOMATIS triggered
   → Auto-link payment ke enrollment_payment
```

**TIDAK PERLU manual run command lagi!** 🎊

---

## 🔍 MONITORING (Production)

### **Check apakah automation berjalan:**

```bash
# Check scheduler logs
tail -f storage/logs/laravel.log | grep "schedule"

# Check monthly payment generation
tail -f storage/logs/laravel.log | grep "Monthly payment"

# Check specific date logs
grep "2025-11-01" storage/logs/laravel-2025-11-01.log
```

---

### **Expected Logs (Tanggal 1):**

```
[2025-11-01 00:01:00] Starting monthly enrollment payments generation
[2025-11-01 00:01:05] Generating payments for billing month: December 2025
[2025-11-01 00:01:10] Monthly enrollment payment generated
    enrollment_payment_id: 2001
    amount: 150.00
[2025-11-01 00:01:15] Successfully Generated: 45
[2025-11-01 00:01:16] Monthly payment generation completed successfully
```

---

## 📊 VERIFICATION QUERIES

### **Check apakah payments ter-generate:**

```sql
-- Check payments untuk bulan depan
SELECT
    ep.id,
    ep.billing_month,
    ep.due_date,
    ep.amount,
    ep.status,
    s.first_name,
    c.name as class_name
FROM enrollment_payments ep
JOIN enrolls e ON e.id = ep.enrollment_id
JOIN students s ON s.id = e.student_id
JOIN classes c ON c.id = e.class_id
WHERE ep.billing_month >= CURDATE()
ORDER BY ep.billing_month, ep.due_date;
```

---

### **Check cron run history:**

```sql
-- Check scheduler run logs (if using spatie/laravel-schedule-monitor)
SELECT * FROM telescope_entries
WHERE type = 'scheduled'
ORDER BY created_at DESC
LIMIT 10;
```

---

## ⚠️ TROUBLESHOOTING

### **Issue: Command tidak jalan otomatis**

**Check:**
```bash
# 1. Verify cron is running
sudo service cron status

# 2. Check crontab is configured
crontab -l

# 3. Test scheduler manually
cd /path/to/encore-api
php artisan schedule:run

# 4. Check logs
tail -f storage/logs/laravel.log
```

---

### **Issue: Payments tidak generate**

**Check:**
```bash
# Manual run untuk debug
php artisan enrollments:generate-monthly-payments --month=2025-11

# Check output
# Should show: "Successfully Generated: X"
```

**Possible causes:**
- Tidak ada active enrollments
- Class `auto_generate_monthly_payments = false`
- Enrollment `status != 'active'`
- Trial enrollments (di-skip)

---

## 🚀 QUICK START (First Time Setup)

```bash
# 1. Setup scheduler di Kernel.php (already done ✅)

# 2. Setup crontab di server
crontab -e
# Add: * * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1

# 3. Test manual (for current month testing)
php artisan enrollments:generate-monthly-payments

# 4. Check pending payments via API
curl -X GET https://api.encore.com/api/enrollment-payments/pending \
  -H "Authorization: Bearer {token}"

# 5. Done! 🎉
```

---

## 📋 CHECKLIST PRODUCTION

- [ ] Laravel Scheduler configured in `Kernel.php`
- [ ] System cron added to crontab
- [ ] Cron service running (`service cron status`)
- [ ] Test `php artisan schedule:run` works
- [ ] Webhook configured in Stripe Dashboard
- [ ] Classes have `auto_generate_monthly_payments = true`
- [ ] Test end-to-end flow (generate → pay → verify)
- [ ] Monitoring/logging setup
- [ ] Notifications configured (optional)

---

## 💡 TIPS

### **Best Practice:**

1. **Test di staging dulu:**
   ```bash
   # Generate untuk test month
   php artisan enrollments:generate-monthly-payments --month=2025-11
   ```

2. **Monitor first production run:**
   ```bash
   # Watch logs saat tanggal 1
   tail -f storage/logs/laravel.log
   ```

3. **Setup alerts (optional):**
   - Email jika generation failed
   - Slack notification jika ada error
   - Dashboard untuk monitoring

4. **Backup schedule:**
   ```bash
   # Backup before first production run
   php artisan backup:run
   ```

---

## 📞 NEED HELP?

**Command not working?**
```bash
# Check Laravel version
php artisan --version

# Check scheduled commands
php artisan schedule:list

# Clear cache
php artisan cache:clear
php artisan config:clear
```

**Still not working?**
- Check server timezone: `date`
- Check PHP timezone: `php -i | grep timezone`
- Check Laravel logs: `storage/logs/laravel.log`

---

**Last Updated:** 2025-10-16

**Status:** ✅ Ready for Production

**Setup Time:** 5 minutes

**Maintenance:** Zero (Fully Automated)
