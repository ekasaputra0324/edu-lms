# 💰 Monthly Payment System - Complete Guide

**Feature:** Automated Monthly Payment Generation and Processing

**Purpose:** Sistem pembayaran bulanan otomatis untuk student yang sudah enrolled

**Last Updated:** 2025-10-16

---

## 📋 Table of Contents

1. [System Overview](#system-overview)
2. [How It Works](#how-it-works)
3. [Complete Flow Step-by-Step](#complete-flow-step-by-step)
4. [Trade Discount System](#trade-discount-system)
5. [Season End Auto-Deactivate](#season-end-auto-deactivate)
6. [API Endpoints](#api-endpoints)
7. [Cron Job & Automation](#cron-job--automation)
8. [Payment Status Lifecycle](#payment-status-lifecycle)
9. [Error Handling](#error-handling)
10. [Testing Guide](#testing-guide)

---

## 🎯 System Overview

### **Konsep Utama:**

Sistem monthly payment **otomatis generate tagihan** setiap bulan untuk student yang sudah enrolled di class. Parent tidak perlu manual request payment, sistem yang akan create `enrollment_payment` record setiap bulan.

### **Komponen System:**

```
┌─────────────────────────────────────────────────┐
│           MONTHLY PAYMENT SYSTEM                │
└─────────────────────────────────────────────────┘

1. EnrollmentPayment (tagihan bulanan)
   ├── billing_month (bulan tagihan)
   ├── due_date (tanggal jatuh tempo)
   ├── amount (jumlah yang harus dibayar)
   └── status (pending/paid/overdue/cancelled)

2. Cron Job (automated)
   ├── Generate payments tanggal 1 setiap bulan
   ├── Mark overdue payments otomatis
   └── Run via Laravel Scheduler

3. Payment (record pembayaran actual)
   ├── Links to EnrollmentPayment via enrollment_payment_id
   ├── Processed via Stripe
   └── Auto-linked via webhook after success

4. Enrollment (data student enrolled)
   ├── Active enrollments get monthly payments
   ├── Trial enrollments SKIP (excluded)
   └── Billing info stored here
```

---

## 🔄 How It Works

### **Step-by-Step Process:**

```
┌──────────────────────────────────────────────────────┐
│  MONTH 0: Student Enrolls in Class                  │
└──────────────────────────────────────────────────────┘
Student bayar enrollment fee (one-time)
→ Enrollment created with status='active'
→ Billing info setup (billing_day_of_month, next_payment_due_date)

┌──────────────────────────────────────────────────────┐
│  MONTH 1: Tanggal 1 (CRON JOB RUN)                  │
└──────────────────────────────────────────────────────┘
Cron job otomatis run command:
→ php artisan enrollments:generate-monthly-payments

System scan SEMUA active enrollments
→ Create EnrollmentPayment untuk billing_month = next month
→ Status: 'pending'
→ Due date: Set sesuai billing_day_of_month

┌──────────────────────────────────────────────────────┐
│  MONTH 1: Parent Cek Pending Payments               │
└──────────────────────────────────────────────────────┘
GET /api/enrollment-payments/pending
→ Lihat semua tagihan yang belum dibayar
→ Dapat info: amount, due_date, billing_month, class

┌──────────────────────────────────────────────────────┐
│  MONTH 1: Parent Bayar via Stripe                   │
└──────────────────────────────────────────────────────┘
POST /api/payments/create-payment-intent
Body: {
  "payment_type": "monthly_fee",
  "enrollment_payment_id": 2001  ← PENTING!
}

Webhook triggered after payment success
→ Auto-link payment ke enrollment_payment
→ Update status: 'pending' → 'paid'
→ Update enrollment billing dates

┌──────────────────────────────────────────────────────┐
│  MONTH 2: Repeat (tanggal 1)                        │
└──────────────────────────────────────────────────────┘
Cron job run lagi
→ Generate payment untuk month 3
→ Repeat cycle...
```

---

## 📝 Complete Flow Step-by-Step

### **SCENARIO: Student John Sudah Enrolled, Bayar Monthly Fee**

---

### **STEP 1: Login** 🔐

```http
POST /api/login
Content-Type: application/json

{
  "email": "parent@example.com",
  "password": "password"
}
```

**Response:**
```json
{
  "success": true,
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

📝 **Simpan token untuk request berikutnya**

---

### **STEP 2: Cek Pending Payments** 💵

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
        "due_date": "2025-11-01",
        "formatted_due_date": "Nov 01, 2025",
        "billing_month": "November 2025",
        "days_until_due": 15,
        "class": {
          "id": 5,
          "name": "Piano Beginner"
        },
        "student": {
          "id": 102,
          "name": "John Smith"
        }
      },
      {
        "id": 2002,
        "amount": 200.00,
        "formatted_amount": "$200.00",
        "due_date": "2025-11-01",
        "formatted_due_date": "Nov 01, 2025",
        "billing_month": "November 2025",
        "days_until_due": 15,
        "class": {
          "id": 8,
          "name": "Guitar Advanced"
        },
        "student": {
          "id": 103,
          "name": "Jane Smith"
        }
      }
    ],
    "summary": {
      "total_count": 2,
      "total_amount": 350.00,
      "formatted_total_amount": "$350.00"
    }
  }
}
```

**📊 Informasi yang didapat:**
- Semua tagihan pending untuk family ini
- Due date masing-masing
- Total amount yang harus dibayar
- Class dan student info

📝 **Pilih payment mana yang mau dibayar (contoh: id = 2001)**

---

### **STEP 3: Get Payment Details (Optional)** 🔍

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
    "formatted_amount": "$150.00",
    "status": "pending",
    "due_date": "2025-11-01",
    "formatted_due_date": "Nov 01, 2025",
    "billing_month": "November 2025",
    "days_until_due": 15,
    "days_overdue": 0,
    "notes": "Auto-generated monthly payment",
    "class": {
      "id": 5,
      "name": "Piano Beginner",
      "instructor": "Ms. Sarah"
    },
    "student": {
      "id": 102,
      "name": "John Smith"
    },
    "payment_info": null
  }
}
```

---

### **STEP 4: Bayar Monthly Fee via Stripe** 💳

```http
POST /api/payments/create-payment-intent
Authorization: Bearer {token}
Content-Type: application/json

{
  "amount": 150.00,
  "currency": "usd",
  "payment_type": "monthly_fee",
  "payment_method": "stripe",
  "description": "Monthly payment - Piano Beginner - November 2025",
  "customer_id": "cus_ABC123",
  "enrollment_payment_id": 2001,
  "student_id": 102
}
```

**‼️ FIELD PENTING:**
- `payment_type: "monthly_fee"` → Wajib untuk monthly payment
- `enrollment_payment_id: 2001` → **SANGAT PENTING!** Link payment ke tagihan

**Response:**
```json
{
  "success": true,
  "data": {
    "client_secret": "pi_3ABC123_secret_XYZ789",
    "payment_intent_id": "pi_3ABC123",
    "payment_record_id": 1005,
    "amount": 15000,
    "currency": "usd",
    "status": "requires_payment_method",
    "payment_method": "stripe"
  }
}
```

📝 **Gunakan `client_secret` untuk complete payment via Stripe SDK di mobile app**

---

### **STEP 5: Complete Payment di Mobile App** 📱

```dart
// Flutter/Dart example
final paymentSheet = await Stripe.instance.initPaymentSheet(
  paymentSheetParameters: SetupPaymentSheetParameters(
    paymentIntentClientSecret: clientSecret,
    merchantDisplayName: 'Encore Music School',
  ),
);

await Stripe.instance.presentPaymentSheet();
// Payment berhasil!
```

---

### **STEP 6: Webhook Auto-Link Payment** 🤖

**Yang terjadi di backend setelah payment sukses:**

1. **Stripe webhook triggered** → `payment_intent.succeeded`
2. **System find Payment** record by `stripe_payment_intent_id`
3. **Check `enrollment_payment_id`** ada di Payment record
4. **Auto-link** payment ke EnrollmentPayment:
   ```php
   $enrollmentPayment->payment_id = $payment->id;
   $enrollmentPayment->status = 'paid';
   $enrollmentPayment->save();
   ```
5. **Update enrollment billing**:
   ```php
   $enrollment->updateNextPaymentDue(); // Prepare next month
   ```
6. **Send FCM notification** ke parent

**📋 Log yang tercipta:**
```
[info] Monthly payment linked to enrollment_payment
[info] payment_id: 1005
[info] enrollment_payment_id: 2001
```

---

### **STEP 7: Verify Payment Success** ✅

**Option A: Check via pending payments (payment sudah hilang)**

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
        "id": 2002,
        "amount": 200.00,
        "billing_month": "November 2025",
        "class": {
          "name": "Guitar Advanced"
        }
      }
    ],
    "summary": {
      "total_count": 1,
      "total_amount": 200.00
    }
  }
}
```

**✅ Payment id 2001 sudah tidak ada di pending** (sudah paid!)

---

**Option B: Check specific payment details**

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
    "status": "paid",  ← STATUS BERUBAH!
    "billing_month": "November 2025",
    "payment_info": {
      "id": 1005,
      "payment_method": "stripe",
      "paid_at": "2025-10-16 15:30:00"
    }
  }
}
```

**✅ Status berubah dari 'pending' → 'paid'**
**✅ Payment info sudah ada (linked!)**

---

**Option C: Check payment history**

```http
GET /api/payments/history
Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1005,
        "amount": 150.00,
        "status": "succeeded",
        "payment_type": "monthly_fee",
        "paid_at": "2025-10-16 15:30:00",
        "description": "Monthly payment - Piano Beginner - November 2025",
        "student": {
          "id": 102,
          "name": "John Smith"
        }
      }
    ]
  }
}
```

---

### **STEP 8: Bulan Depan (Repeat)** 🔁

**Tanggal 1 December:**
- Cron job otomatis run lagi
- Generate EnrollmentPayment baru untuk billing_month = January 2026
- Parent cek pending, bayar lagi
- Cycle berulang...

---

## 💸 Trade Discount System

### **Overview:**

Ketika student mendapat approved trade request dengan custom price (harga diskon), sistem **otomatis apply diskon untuk SEMUA monthly payments** selama enrollment active.

### **How It Works:**

```
┌──────────────────────────────────────────────────┐
│  TRADE REQUEST FLOW                              │
└──────────────────────────────────────────────────┘

1. Student submit trade request
   ├── Original class price: $150/month
   └── Requested price: $100/month (diskon $50)

2. Admin/Instructor APPROVE trade
   ├── approved_price: $100
   └── Status: 'approved'

3. Student bayar dengan approved price
   POST /api/payments/create-payment-intent
   {
     "amount": 100.00,
     "payment_type": "class_enrollment",
     "trade_request_id": 123
   }

4. Webhook creates enrollment dengan custom_price
   ├── trade_request_id: 123
   ├── custom_price: 100.00  ← DISKON PRICE
   ├── use_custom_price: true  ← FLAG ACTIVE
   └── status: 'active'

5. ALL monthly payments use custom_price
   ├── Month 1: $100 (diskon applied ✅)
   ├── Month 2: $100 (diskon applied ✅)
   └── Month 3: $100 (diskon applied ✅)
```

---

### **Code Implementation:**

**1. Enrollment Creation with Custom Price**

File: `app/Http/Controllers/PaymentController.php:903-908`

```php
// When payment succeeds for trade request
if ($tradeRequest) {
    $enrollData['trade_request_id'] = $tradeRequest->id;
    $enrollData['custom_price'] = $tradeRequest->approved_price;  // ✅ Diskon price
    $enrollData['use_custom_price'] = true;  // ✅ Flag enabled
    $enrollData['payment_category'] = $tradeRequest->payment_category ?? 'monthly';
}

Enroll::create($enrollData);
```

**Result in database:**
```sql
enrolls table:
├── id: 501
├── student_id: 102
├── class_id: 5
├── status: 'active'
├── trade_request_id: 123
├── custom_price: 100.00  ← Diskon price (original: 150.00)
└── use_custom_price: true  ← Active flag
```

---

**2. Monthly Payment Generation Uses Custom Price**

File: `app/Services/EnrollmentPaymentService.php:30`

```php
public function generateMonthlyPayment(Enroll $enrollment, ?Carbon $billingMonth = null)
{
    // Get effective price (custom price if set, otherwise class price)
    $monthlyPrice = $enrollment->getEffectivePrice();

    // Create enrollment_payment with custom price
    EnrollmentPayment::create([
        'enrollment_id' => $enrollment->id,
        'amount' => $monthlyPrice,  // ← Uses custom_price if available
        // ...
    ]);
}
```

---

**3. getEffectivePrice() Method**

File: `app/Models/Enroll.php:235-244`

```php
public function getEffectivePrice(): float
{
    // ✅ Check if enrollment has custom price
    if ($this->use_custom_price && $this->custom_price > 0) {
        return (float) $this->custom_price;  // ← Return diskon price
    }

    // Default: use class price
    $class = $this->class;
    return (float) ($class->monthly_price ?? $class->production_cost ?? 0);
}
```

---

### **Example Scenario:**

**Class:** Piano Beginner (3 months: Oct - Jan)

**Original Price:** $150/month

**Trade Request:**
- Student: John (ID: 102)
- Requested Price: $100/month
- Status: Approved ✅

---

**Payment Timeline:**

| Month | Payment Type | Amount | Notes |
|-------|-------------|--------|-------|
| Oct 2025 | Initial (Trade) | $100 | ✅ Diskon applied |
| Dec 2025 | Monthly (Auto) | $100 | ✅ Diskon applied |
| Jan 2026 | Monthly (Auto) | $100 | ✅ Diskon applied |

**Total Paid:** $300 (3 months)

**Total Saved:** $150 (vs full price: $450)

---

### **Key Benefits:**

1. **Permanent Discount:** Once approved, diskon berlaku selamanya untuk enrollment tersebut
2. **Automatic:** Tidak perlu setup manual setiap bulan
3. **Secure:** Custom price locked di enrollment record, tidak bisa diubah sembarangan
4. **Traceable:** Link ke trade_request_id untuk audit trail

---

### **Student Dropout Scenario:**

**Q: Apa yang terjadi kalau student keluar di tengah-tengah?**

**Scenario A: Student belum bayar monthly payment**

```
enrollment_payments:
├── billing_month: Dec 2025, status: 'pending', amount: $100
└── billing_month: Jan 2026, status: 'pending', amount: $100

Admin action:
1. Update enrollment status → 'dropped'
2. Cancel pending payments → status: 'cancelled'
3. Student tidak perlu bayar lagi ✅
```

**Scenario B: Student sudah bayar semua**

```
enrollment_payments:
├── billing_month: Dec 2025, status: 'paid', amount: $100
└── billing_month: Jan 2026, status: 'paid', amount: $100

Admin action:
1. Update enrollment status → 'dropped'
2. No more future payments generated ✅
3. Refund policy applies (jika ada)
```

---

## 🏁 Season End Auto-Deactivate

### **Overview:**

Sistem **otomatis deactivate enrollment** ketika season kelas berakhir. Ini mencegah system generate monthly payment untuk kelas yang sudah selesai.

### **Why Important:**

- Semua class punya **season** dengan start_date dan end_date
- Ketika season berakhir, enrollment harus di-deactivate
- Pending/overdue payments di-cancel otomatis
- Prevents unnecessary payment generation

---

### **How It Works:**

```
┌──────────────────────────────────────────────────┐
│  SEASON END DEACTIVATION FLOW                    │
└──────────────────────────────────────────────────┘

1. Class has season
   ├── Season: Summer 2025
   ├── start_date: 2025-10-16
   └── end_date: 2026-01-16

2. Student enrolled in class
   ├── Enrollment status: 'active'
   ├── Monthly payments being generated
   └── Season still running ✅

3. Season end_date reached (2026-01-16)
   └── Class season officially ends

4. Cron job runs daily (00:10)
   ├── Command: enrollments:deactivate-expired
   └── Scans for expired enrollments

5. System finds expired enrollment
   ├── end_date < today? YES
   └── Enrollment status: 'active'

6. Auto-deactivate enrollment
   ├── Update enrollment status → 'inactive'
   ├── Cancel pending/overdue payments
   └── Log action for audit

7. Result
   ├── Enrollment deactivated ✅
   ├── No more monthly payments generated ✅
   └── Pending payments cancelled ✅
```

---

### **Season End Date Check in Payment Generation:**

**File:** `app/Services/EnrollmentPaymentService.php:53-69`

```php
public function generateMonthlyPayment(Enroll $enrollment, ?Carbon $billingMonth = null)
{
    // ... (other checks)

    // ✅ Check if billing month exceeds season end date
    $class = $enrollment->class;
    if ($class->season_id && $class->season) {
        $seasonEndDate = Carbon::parse($class->season->end_date);

        // Don't generate payment if billing month is after season ends
        if ($billingMonth->greaterThan($seasonEndDate)) {
            Log::info('Skipping monthly payment: Billing month exceeds season end date', [
                'enrollment_id' => $enrollment->id,
                'season_end_date' => $seasonEndDate->toDateString(),
                'billing_month' => $billingMonth->format('Y-m'),
            ]);
            return null;  // Skip payment generation
        }
    }

    // Continue generating payment...
}
```

**Result:** System tidak akan generate monthly payment untuk bulan setelah season berakhir.

---

### **Auto-Deactivate Command:**

**Command:** `php artisan enrollments:deactivate-expired`

**File:** `app/Console/Commands/DeactivateExpiredEnrollments.php`

**What it does:**
1. Find all **active enrollments** where season has ended (end_date < today)
2. Deactivate enrollment (status → 'inactive')
3. Cancel all pending/overdue payments
4. Log all actions for audit trail

**Options:**
```bash
# Dry run mode (preview without making changes)
php artisan enrollments:deactivate-expired --dry-run

# Normal run (apply changes)
php artisan enrollments:deactivate-expired
```

**Example Output:**

```
Starting expired enrollments deactivation...
Found 3 expired enrollment(s)

Processing Enrollment ID: 501
  Student: John Smith
  Class: Piano Beginner
  Season: Summer 2025 (ended: 2026-01-16)
  ✓ Deactivated (cancelled 2 pending payment(s))

Processing Enrollment ID: 502
  Student: Jane Doe
  Class: Guitar Advanced
  Season: Summer 2025 (ended: 2026-01-16)
  ✓ Deactivated (cancelled 1 pending payment(s))

Processing Enrollment ID: 503
  Student: Bob Wilson
  Class: Drums Basic
  Season: Summer 2025 (ended: 2026-01-16)
  ✓ Deactivated (cancelled 0 pending payment(s))

=== Deactivation Summary ===
Enrollments deactivated: 3
Payments cancelled: 3

✓ Expired enrollments deactivation completed successfully
```

---

### **Scheduled Automation:**

**File:** `app/Console/Kernel.php:40-43`

```php
protected function schedule(Schedule $schedule)
{
    // ... (other scheduled commands)

    // Deactivate expired enrollments (season ended) - runs daily at 00:10
    $schedule->command('enrollments:deactivate-expired')
             ->dailyAt('00:10')
             ->withoutOverlapping();
}
```

**Schedule:**
- Runs **daily at 00:10** (after monthly payment generation at 00:00)
- Uses `withoutOverlapping()` to prevent duplicate runs
- Fully automated - no manual intervention needed

---

### **Complete Enrollment Lifecycle:**

```
┌─────────────────────────────────────────────────┐
│  ENROLLMENT LIFECYCLE WITH SEASON               │
└─────────────────────────────────────────────────┘

Oct 16, 2025: Student enrolls
├── Enrollment created
├── Status: 'active'
└── Season: Summer 2025 (ends Jan 16, 2026)

Nov 1, 2025: First monthly payment
├── System generates EnrollmentPayment
├── billing_month: December 2025
└── Amount: $150 (or custom_price if trade)

Dec 1, 2025: Second monthly payment
├── System generates EnrollmentPayment
├── billing_month: January 2026
├── Check: January 2026 <= Season end (Jan 16)? ✅ YES
└── Payment generated

Jan 1, 2026: Try to generate third payment
├── System checks billing_month: February 2026
├── Check: February 2026 <= Season end (Jan 16)? ❌ NO
├── Skip payment generation
└── Log: "Billing month exceeds season end date"

Jan 17, 2026: Auto-deactivate
├── Cron runs: enrollments:deactivate-expired
├── Check: end_date (Jan 16) < today (Jan 17)? ✅ YES
├── Deactivate enrollment → status: 'inactive'
├── Cancel pending payments (if any)
└── Enrollment lifecycle complete ✅
```

---

### **Database Changes After Deactivation:**

**Before:**
```sql
-- Enrollment
SELECT * FROM enrolls WHERE id = 501;
├── status: 'active'

-- Pending payments
SELECT * FROM enrollment_payments WHERE enrollment_id = 501;
├── id: 2001, billing_month: 2026-01-01, status: 'pending'
└── id: 2002, billing_month: 2026-02-01, status: 'pending'
```

**After Deactivation:**
```sql
-- Enrollment
SELECT * FROM enrolls WHERE id = 501;
├── status: 'inactive'  ← Changed

-- Cancelled payments
SELECT * FROM enrollment_payments WHERE enrollment_id = 501;
├── id: 2001, status: 'cancelled'  ← Changed
│   notes: 'Auto-cancelled: Season ended on 2026-01-16'
└── id: 2002, status: 'cancelled'  ← Changed
    notes: 'Auto-cancelled: Season ended on 2026-01-16'
```

---

### **Testing the Command:**

```bash
# 1. Check current seasons
SELECT id, name, start_date, end_date FROM seasons;

# 2. Dry run to preview what would happen
php artisan enrollments:deactivate-expired --dry-run

# 3. View output (no actual changes)
🔍 DRY RUN MODE - No changes will be made
Found 2 expired enrollment(s)
...
→ Would deactivate (cancel 2 pending payment(s))

# 4. Run actual deactivation
php artisan enrollments:deactivate-expired

# 5. Verify results
SELECT id, student_id, class_id, status FROM enrolls WHERE status = 'inactive';
```

---

## 🔌 API Endpoints

### **1. GET /api/enrollment-payments/pending**

**Purpose:** Cek semua tagihan pending untuk family

**Authorization:** Required (Bearer token)

**Response:**
```json
{
  "success": true,
  "data": {
    "payments": [ array of pending payments ],
    "summary": {
      "total_count": 2,
      "total_amount": 350.00
    }
  }
}
```

**Use Case:**
- Show di dashboard: "You have 2 pending payments"
- List semua tagihan yang harus dibayar
- Calculate total amount due

---

### **2. GET /api/enrollment-payments/overdue**

**Purpose:** Cek tagihan yang sudah overdue (lewat due_date)

**Authorization:** Required (Bearer token)

**Response:**
```json
{
  "success": true,
  "data": {
    "payments": [ array of overdue payments ],
    "summary": {
      "total_count": 1,
      "total_amount": 150.00
    }
  }
}
```

**Use Case:**
- Warning banner: "You have 1 overdue payment!"
- Late payment reminders
- Show days_overdue

---

### **3. GET /api/enrollment-payments/{id}**

**Purpose:** Detail payment tertentu

**Authorization:** Required (Bearer token)

**Parameters:**
- `id` (path) - EnrollmentPayment ID

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 2001,
    "amount": 150.00,
    "status": "pending",
    "due_date": "2025-11-01",
    "billing_month": "November 2025",
    "days_until_due": 15,
    "class": { ... },
    "student": { ... },
    "payment_info": null
  }
}
```

---

### **4. POST /api/payments/create-payment-intent**

**Purpose:** Create payment intent untuk bayar monthly fee

**Authorization:** Required (Bearer token)

**Required Fields:**
```json
{
  "amount": 150.00,
  "currency": "usd",
  "payment_type": "monthly_fee",  ← WAJIB
  "payment_method": "stripe",
  "enrollment_payment_id": 2001,  ← WAJIB untuk auto-link
  "customer_id": "cus_ABC123"
}
```

**Optional Fields:**
```json
{
  "description": "Monthly payment - Piano - Nov 2025",
  "student_id": 102  // For reference
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "client_secret": "pi_xxx_secret_yyy",
    "payment_intent_id": "pi_xxx",
    "payment_record_id": 1005,
    "amount": 15000,
    "currency": "usd"
  }
}
```

---

## ⏰ Cron Job & Automation

### **Command untuk Generate Monthly Payments:**

```bash
php artisan enrollments:generate-monthly-payments
```

**Default behavior:**
- Generate untuk **next month** (bulan depan)
- Scan semua **active enrollments** (status='active')
- Skip **trial enrollments** (status='trial' or is_trial=true)
- Skip class yang **auto_generate_monthly_payments=false**

**Options:**
```bash
# Generate untuk bulan tertentu
php artisan enrollments:generate-monthly-payments --month=2025-11

# Manual test untuk current month
php artisan enrollments:generate-monthly-payments --month=2025-10
```

**Output:**
```
Starting monthly enrollment payments generation...
Generating payments for billing_month: November 2025

=== Generation Results ===
Billing Month: 2025-11
Successfully Generated: 45
Failed: 0

✓ Monthly payment generation completed successfully
```

---

### **Laravel Scheduler Setup:**

**File:** `app/Console/Kernel.php`

```php
protected function schedule(Schedule $schedule)
{
    // Generate monthly payments every 1st of the month at 00:00
    $schedule->command('enrollments:generate-monthly-payments')
        ->monthlyOn(1, '00:00')
        ->withoutOverlapping();

    // Mark overdue payments daily at midnight
    $schedule->command('enrollments:mark-overdue-payments')
        ->daily()
        ->withoutOverlapping();

    // Deactivate expired enrollments daily at 00:10
    $schedule->command('enrollments:deactivate-expired')
        ->dailyAt('00:10')
        ->withoutOverlapping();
}
```

**Schedule Timeline:**
```
00:00 → Generate monthly payments (runs 1st of month)
00:05 → Mark overdue payments (runs daily)
00:10 → Deactivate expired enrollments (runs daily)
```

**Enable Laravel Scheduler via cron:**
```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

---

### **Command untuk Mark Overdue:**

```bash
php artisan enrollments:mark-overdue-payments
```

**Purpose:**
- Scan semua EnrollmentPayment dengan status='pending'
- Check if due_date < now()
- Update status dari 'pending' → 'overdue'

---

## 📊 Payment Status Lifecycle

### **EnrollmentPayment Status:**

```
┌─────────┐
│ pending │  ← Created by cron job
└─────────┘
     │
     ├─── User bayar (before due_date)
     │    ↓
     │  ┌──────┐
     │  │ paid │  ← Status after payment linked
     │  └──────┘
     │
     └─── due_date passed (not paid)
          ↓
        ┌──────────┐
        │ overdue  │  ← Marked by cron daily
        └──────────┘
             │
             ├─── User bayar (late)
             │    ↓
             │  ┌──────┐
             │  │ paid │
             │  └──────┘
             │
             └─── Admin cancel
                  ↓
                ┌───────────┐
                │ cancelled │
                └───────────┘
```

---

### **Status Definitions:**

| Status | Description | User Action | System Action |
|--------|-------------|-------------|---------------|
| `pending` | Tagihan baru dibuat, belum dibayar | Can pay | Wait for payment |
| `paid` | Sudah dibayar | N/A | Payment linked |
| `overdue` | Lewat due_date, belum bayar | Can pay (late) | Send reminders |
| `cancelled` | Dibatalkan oleh admin | N/A | No charge |

---

## 🚨 Error Handling

### **Common Issues & Solutions:**

#### **Issue 1: Payment tidak auto-link setelah bayar**

**Symptoms:**
- Payment sukses di Stripe
- EnrollmentPayment masih status='pending'
- payment_info = null

**Possible Causes:**
1. `enrollment_payment_id` tidak dikirim saat create payment intent
2. Webhook tidak triggered
3. Webhook signature verification failed

**Solution:**
```bash
# Check webhook logs
tail -f storage/logs/laravel.log | grep "webhook"

# Manual sync (for testing)
POST /api/payments/sync/{payment_intent_id}
```

**Prevention:**
- ALWAYS kirim `enrollment_payment_id` saat create payment
- Verify webhook secret configured correctly
- Test webhook via Stripe CLI

---

#### **Issue 2: Duplicate EnrollmentPayment untuk bulan yang sama**

**Symptoms:**
- Multiple records dengan billing_month sama untuk satu enrollment

**Cause:**
- Cron job run multiple times dalam sehari
- Manual command run berkali-kali

**Prevention:**
- Service `generateMonthlyPayment()` sudah ada check:
  ```php
  // Check if payment already exists for this month
  $existingPayment = EnrollmentPayment::where('enrollment_id', $enrollment->id)
      ->whereYear('billing_month', $billingMonth->year)
      ->whereMonth('billing_month', $billingMonth->month)
      ->first();

  if ($existingPayment) {
      return $existingPayment; // Return existing, don't create new
  }
  ```

---

#### **Issue 3: Trial enrollment dapat monthly payment**

**Symptoms:**
- Enrollment dengan status='trial' muncul di pending payments

**Cause:**
- Status tidak berubah setelah trial

**Solution:**
```php
// Check enrollment status
SELECT * FROM enrolls WHERE id = 502;

// If status should be 'trial' but shows 'active', update:
UPDATE enrolls SET status = 'trial' WHERE id = 502 AND is_trial = true;
```

**Prevention:**
- Service `generateMonthlyPaymentsForAll()` sudah ada filter:
  ```php
  $enrollments = Enroll::active()
      ->nonTrial()  // Skip trials
      ->whereHas('class', function($query) {
          $query->where('auto_generate_monthly_payments', true);
      })
      ->get();
  ```

---

## 🧪 Testing Guide

### **Test Scenario 1: End-to-End Flow**

```bash
# 1. Setup: Create active enrollment
POST /api/enrollments/create
{
  "student_id": 102,
  "class_id": 5
}

# 2. Generate monthly payment (manual for testing)
php artisan enrollments:generate-monthly-payments --month=2025-11

# 3. Check pending payments
GET /api/enrollment-payments/pending

# 4. Pay monthly fee
POST /api/payments/create-payment-intent
{
  "payment_type": "monthly_fee",
  "enrollment_payment_id": 2001,
  "amount": 150.00
}

# 5. Complete payment via Stripe SDK

# 6. Verify auto-link worked
GET /api/enrollment-payments/2001
# Should show status='paid' and payment_info filled
```

---

### **Test Scenario 2: Multiple Students**

```bash
# Generate payments for family with 2 students
php artisan enrollments:generate-monthly-payments

# Check all pending
GET /api/enrollment-payments/pending
# Should show multiple payments grouped by student

# Pay one by one or batch
```

---

### **Test Scenario 3: Overdue Payment**

```bash
# 1. Create enrollment_payment with past due_date
INSERT INTO enrollment_payments (
  enrollment_id, billing_month, due_date, amount, status
) VALUES (
  501, '2025-10-01', '2025-10-15', 150.00, 'pending'
);

# 2. Run mark overdue command
php artisan enrollments:mark-overdue-payments

# 3. Check overdue payments
GET /api/enrollment-payments/overdue
# Should show the payment

# 4. User can still pay (late payment)
POST /api/payments/create-payment-intent
{
  "enrollment_payment_id": 2001,
  ...
}
```

---

### **Test Scenario 4: Auto-generation Every Month**

```bash
# Month 1: October - Generate for November
php artisan enrollments:generate-monthly-payments --month=2025-11

# Month 2: November - Generate for December
php artisan enrollments:generate-monthly-payments --month=2025-12

# Verify no duplicates
SELECT enrollment_id, billing_month, COUNT(*)
FROM enrollment_payments
GROUP BY enrollment_id, billing_month
HAVING COUNT(*) > 1;
# Should return 0 rows
```

---

## 💡 Best Practices

### **For Backend:**

1. **Always use `enrollment_payment_id`** saat create monthly payment
   ```php
   'enrollment_payment_id' => $request->enrollment_payment_id,
   ```

2. **Check enrollment status** sebelum generate:
   ```php
   ->where('status', 'active')
   ->where('is_trial', false)
   ```

3. **Log everything** untuk debugging:
   ```php
   Log::info('Monthly payment linked', [
       'payment_id' => $payment->id,
       'enrollment_payment_id' => $enrollmentPayment->id
   ]);
   ```

4. **Handle webhook failures gracefully**:
   ```php
   try {
       $this->processMonthlyFeePayment($payment);
   } catch (\Exception $e) {
       Log::error('Failed to process monthly fee: ' . $e->getMessage());
   }
   ```

---

### **For Mobile App:**

1. **Show pending payments prominently:**
   ```
   Dashboard:
   ┌────────────────────────────────┐
   │ ⚠️ You have 2 pending payments │
   │ Total: $350.00                 │
   │ [View Payments]                │
   └────────────────────────────────┘
   ```

2. **Display due dates clearly:**
   ```
   Payment for Piano Beginner
   Due: Nov 01, 2025 (15 days left)
   Amount: $150.00
   [Pay Now]
   ```

3. **Handle overdue gracefully:**
   ```
   ⚠️ OVERDUE: 5 days late
   Late fee may apply
   Amount: $150.00
   [Pay Now]
   ```

4. **Save `enrollment_payment_id` secara reliable:**
   ```dart
   final paymentData = {
     'amount': payment.amount,
     'payment_type': 'monthly_fee',
     'enrollment_payment_id': payment.id, // PENTING!
   };
   ```

---

## 📋 Summary Checklist

### **System Setup:**
- [ ] Laravel Scheduler configured
- [ ] Cron job running (`* * * * *`)
- [ ] Webhook secret configured
- [ ] Stripe webhooks enabled
- [ ] All scheduled commands working:
  - [ ] `enrollments:generate-monthly-payments` (monthly at 00:00)
  - [ ] `enrollments:mark-overdue-payments` (daily)
  - [ ] `enrollments:deactivate-expired` (daily at 00:10)

### **For Each Class:**
- [ ] Class has `season_id` linked to valid season
- [ ] Season has valid `start_date` and `end_date`
- [ ] Class has `auto_generate_monthly_payments = true`
- [ ] Monthly price configured (`monthly_price` or `production_cost`)

### **For Each Enrollment:**
- [ ] Enrollment has `status = 'active'`
- [ ] Enrollment has `billing_day_of_month` set
- [ ] If trade discount: `use_custom_price = true` and `custom_price` set
- [ ] If trial: `is_trial = true` or `status = 'trial'`

### **For Each Payment:**
- [ ] Include `payment_type = 'monthly_fee'`
- [ ] Include `enrollment_payment_id`
- [ ] Verify webhook triggered
- [ ] Check status changed to 'paid'
- [ ] Verify custom_price applied if enrollment has trade discount

### **Season Management:**
- [ ] All classes have valid season assigned
- [ ] Season end dates properly configured
- [ ] Auto-deactivate command tested with `--dry-run`
- [ ] Verify payments not generated after season end

---

## 🚀 Quick Reference

### **Generate Monthly Payments:**
```bash
php artisan enrollments:generate-monthly-payments
```

### **Check Pending:**
```http
GET /api/enrollment-payments/pending
```

### **Pay Monthly:**
```http
POST /api/payments/create-payment-intent
Body: {
  "payment_type": "monthly_fee",
  "enrollment_payment_id": 2001
}
```

### **Verify Success:**
```http
GET /api/enrollment-payments/2001
# status should be 'paid'
```

---

## 📞 Support

**Questions?** Contact:
- **Backend Team:** backend@encore.com
- **DevOps:** devops@encore.com
- **Mobile Team:** mobile@encore.com

---

**Last Updated:** 2025-10-16

**Version:** 1.0.0

**Status:** ✅ Production Ready
