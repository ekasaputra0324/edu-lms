# 🎯 Urutan API - Payment Flow (SIMPLIFIED ✨)

**Simple guide:** Urutan API dari awal sampai ter-enroll dan payment

**🆕 UPDATED:** Simplified flow - reduced API calls with auto-linking via webhook!
- Monthly payment: **3 steps → 1 step** (auto-link via webhook)
- Trial enrollment: **2 steps → 1 step** (auto-enroll via webhook)

---

## 📋 FLOW 1: REGULAR ENROLLMENT (Kelas Biasa)

### Step-by-step dari awal sampai ter-enroll:

**1. Login dulu:**
```http
POST /api/login
Body: {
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
→ Simpan `token` untuk dipakai di request selanjutnya

---

**2. Lihat kelas yang tersedia:**
```http
GET /api/classes
Authorization: Bearer {token}
```
**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 5,
      "name": "Piano Beginner",
      "monthly_price": 150.00
    }
  ]
}
```
→ Pilih `class_id` yang diinginkan (contoh: 5)

---

**3. Lihat student yang ada di family:**
```http
GET /api/profile
Authorization: Bearer {token}
```
**Response:**
```json
{
  "success": true,
  "user": {
    "family": {
      "id": 10,
      "students": [
        {
          "id": 101,
          "first_name": "John",
          "last_name": "Smith"
        },
        {
          "id": 102,
          "first_name": "Jane",
          "last_name": "Smith"
        }
      ]
    }
  }
}
```
→ Pilih `student_id` yang mau dienroll (contoh: 101)

---

**4. Create enrollment (enroll student ke class):**
```http
POST /api/enrollments/create
Authorization: Bearer {token}
Content-Type: application/json

Body: {
  "student_id": 101,
  "class_id": 5,
  "enrollment_date": "2025-10-11"
}
```
**Response:**
```json
{
  "success": true,
  "data": {
    "enrollment_id": 501,
    "student_id": 101,
    "class_id": 5,
    "status": "active"
  }
}
```
→ **Student sudah ter-enroll!** Status: active

---

**5. Bayar enrollment fee (opsional, one-time payment):**
```http
POST /api/payments/create-payment-intent
Authorization: Bearer {token}
Content-Type: application/json

Body: {
  "amount": 50.00,
  "payment_type": "enrollment_fee",
  "payment_method": "stripe",
  "description": "Enrollment fee for Piano class",
  "student_id": 101,
  "class_id": 5
}
```
**Response:**
```json
{
  "success": true,
  "data": {
    "payment_id": 1001,
    "client_secret": "pi_xxx_secret_yyy",
    "amount": 50.00
  }
}
```
→ Gunakan `client_secret` untuk complete payment via Stripe SDK

---

### ✅ SELESAI! Student sudah enrolled ke class.

---

## 💰 LANJUTAN: MONTHLY PAYMENT (Auto-generated)

**6. Tanggal 1 bulan berikutnya (OTOMATIS via cron):**
```bash
# System run otomatis setiap tanggal 1:
php artisan enrollments:generate-monthly-payments

# Atau manual untuk testing:
php artisan enrollments:generate-monthly-payments --month=2025-11
```
→ System otomatis buat `enrollment_payment` dengan status "pending"

---

**7. Family check pending payments:**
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
        "due_date": "2025-11-01",
        "billing_month": "November 2025",
        "student": {
          "id": 101,
          "name": "John Smith"
        },
        "class": {
          "id": 5,
          "name": "Piano Beginner"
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
→ Lihat payment yang harus dibayar, pilih `id` payment (contoh: 2001)

---

**8. Create payment with enrollment_payment_id (SIMPLIFIED - 1 API call):**
```http
POST /api/payments/create-payment-intent
Authorization: Bearer {token}
Content-Type: application/json

Body: {
  "amount": 150.00,
  "currency": "usd",
  "payment_type": "monthly_fee",
  "payment_method": "stripe",
  "description": "Monthly payment for Piano Beginner - November 2025",
  "student_id": 101,
  "enrollment_payment_id": 2001
}
```
**Response:**
```json
{
  "success": true,
  "data": {
    "payment_record_id": 1002,
    "client_secret": "pi_xxx_secret_yyy",
    "amount": 150.00
  }
}
```
→ Gunakan `client_secret` untuk complete payment via Stripe SDK
→ **Webhook akan auto-link payment ke enrollment_payment setelah payment sukses!**

---

**9. Payment selesai!**
- Stripe SDK complete payment → Webhook triggered → Payment auto-linked
- Status enrollment_payment berubah jadi "paid"
- Tidak perlu manual linking lagi! ✨

---

## 🎯 FLOW 2: TRIAL ENROLLMENT

### Step-by-step trial sampai jadi enrolled:

**1. Login:**
```http
POST /api/login
Body: {
  "email": "parent@example.com",
  "password": "password"
}
```
→ Simpan `token`

---

**2. Lihat schedule yang available untuk trial:**
```http
GET /api/family/classes/5/trial-schedules
Authorization: Bearer {token}
```
**Response:**
```json
{
  "success": true,
  "data": {
    "class": {
      "id": 5,
      "name": "Piano Beginner",
      "trial_price": 25.00
    },
    "schedules": [
      {
        "schedule_id": 201,
        "date": "2025-10-15",
        "start_time": "10:00",
        "end_time": "11:00",
        "formatted_date": "Tue, Oct 15, 2025",
        "formatted_time": "10:00 AM - 11:00 AM"
      },
      {
        "schedule_id": 202,
        "date": "2025-10-16",
        "start_time": "14:00",
        "end_time": "15:00"
      }
    ]
  }
}
```
→ Pilih `schedule_id` untuk trial (contoh: 201)

---

**3. Bayar trial fee dan auto-enroll (SIMPLIFIED - 1 API call):**
```http
POST /api/payments/create-payment-intent
Authorization: Bearer {token}
Content-Type: application/json

Body: {
  "amount": 25.00,
  "currency": "usd",
  "payment_type": "trial_fee",
  "payment_method": "stripe",
  "description": "Trial fee for Piano Beginner",
  "student_id": 102,
  "class_id": 5,
  "trial_schedule_id": 201
}
```
**Response:**
```json
{
  "success": true,
  "data": {
    "payment_record_id": 1004,
    "client_secret": "pi_xxx_secret_yyy",
    "amount": 25.00
  }
}
```
→ Gunakan `client_secret` untuk complete payment via Stripe SDK
→ **Webhook akan auto-create trial enrollment setelah payment sukses!**
→ Tidak perlu manual enroll lagi! ✨

**Note:** Kalau `trial_price = null` (trial gratis), **skip payment dan langsung convert to paid enrollment**

---

**4. Payment selesai & enrollment dibuat otomatis:**
- Stripe SDK complete payment → Webhook triggered
- System auto-create trial enrollment with:
  - `student_id`: 102
  - `class_id`: 5
  - `trial_schedule_id`: 201
  - `is_trial`: true
  - `trial_lessons_allowed`: 1

---

**5. Get enrollment_id (untuk check status):**

Setelah payment sukses, ambil enrollment_id dari student's enrollments:
```http
GET /api/students/102/classes
Authorization: Bearer {token}
```
Find the trial enrollment for class_id = 5, save the enrollment_id (e.g., 502)

---

**6. Student attend trial lesson**

Instructor yang mark attendance via web interface. Setelah attend, `trial_lessons_attended` akan bertambah.

---

**7. Check status trial:**
```http
GET /api/family/enrollments/502/trial-status
Authorization: Bearer {token}
```
**Response:**
```json
{
  "success": true,
  "data": {
    "enrollment_id": 502,
    "is_trial": true,
    "trial_started_at": "2025-10-11 10:30:00",
    "trial_lessons_attended": 1,
    "trial_lessons_allowed": 1,
    "trial_converted_at": null,
    "can_convert": true,
    "class": {
      "id": 5,
      "name": "Piano Beginner"
    }
  }
}
```
→ Cek apakah `can_convert = true`

---

**8. Convert trial jadi paid enrollment:**
```http
POST /api/family/enrollments/502/convert-trial
Authorization: Bearer {token}
Content-Type: application/json

Body: {
  "payment_method": "stripe"
}
```
**Response:**
```json
{
  "success": true,
  "message": "Trial converted to paid enrollment successfully",
  "data": {
    "enrollment_id": 502,
    "status": "active",
    "trial_converted_at": "2025-10-11 15:00:00"
  }
}
```
→ **Trial berubah jadi regular enrollment!**
→ System otomatis setup monthly billing

---

### ✅ SELESAI! Trial sudah jadi regular enrollment.

**9. Selanjutnya ikut flow monthly payment** (step 7-8 dari FLOW 1)

Mulai bulan berikutnya, monthly payment akan auto-generated dan family bisa bayar mengikuti step 7-8 di FLOW 1 (simplified flow).

---

## 📊 RINGKASAN SIMPLE (SIMPLIFIED FLOW ✨)

### **REGULAR ENROLLMENT:**
```
Login → Get Classes → Get Students → Enroll → Pay Enrollment Fee
→ [Bulan berikutnya auto-generate payment] → Check Pending → Pay Monthly (auto-linked!)
```

**API calls:**
- **Enrollment:** 4 API (login, classes, profile, enroll)
- **Payment enrollment fee:** 1 API (opsional)
- **Payment monthly** (setiap bulan): **2 API** (check pending, create payment) - Auto-link via webhook! 🎉

**Reduced from 3 to 2 API calls!**

---

### **TRIAL ENROLLMENT:**
```
Login → Get Trial Schedules → Pay Trial Fee (auto-enrolls!)
→ [Attend lesson] → Check Status → Convert to Paid
→ [Bulan berikutnya] → Pay Monthly (auto-linked!)
```

**API calls:**
- **Trial:** **4 API** (login, schedules, pay trial, status, convert) - Auto-enroll via webhook! 🎉
- **Payment monthly** (setiap bulan): **2 API** (check pending, create payment)

**Reduced from 6 to 4 API calls for trial!**

---

## 🔑 POIN PENTING

### 1. **student_id WAJIB** di trial-enroll
Karena satu family bisa punya banyak student, jadi harus specify student mana yang trial.

```json
{
  "student_id": 102,  ← WAJIB!
  "schedule_id": 201
}
```

---

### 2. **Monthly payment AUTO-GENERATED**
System otomatis generate payment setiap tanggal 1 via cron:
```bash
php artisan enrollments:generate-monthly-payments
```

Tidak perlu manual create payment. Family tinggal:
- Check pending payments
- Bayar yang mana
- Link payment

---

### 3. **Stripe payment flow** (SIMPLIFIED - 1 step! 🎉)
```
1. Create payment intent with enrollment_payment_id → POST /payments/create-payment-intent
   → Webhook auto-links after success! ✨
```

**Old flow (deprecated):**
```
1. Get payment_params     → POST /enrollment-payments/{id}/pay [REMOVED]
2. Create payment intent  → POST /payments/create-payment-intent
3. Link payment           → POST /enrollment-payments/{id}/link-payment [REMOVED]
```

---

### 4. **Trial bisa gratis**
Jika `trial_price = null`, skip payment trial fee.

Cek di response step 2 (Get trial schedules):
```json
{
  "class": {
    "trial_price": null  ← Gratis! Skip step 4
  }
}
```

---

### 5. **Convert trial otomatis setup monthly billing**
Setelah convert, enrollment langsung dapat monthly billing. Bulan berikutnya auto-generate payment.

---

## 🧪 Testing Order (SIMPLIFIED FLOW ✨)

### Test Regular Enrollment:
1. ✅ Login
2. ✅ Get classes
3. ✅ Get profile (family & students)
4. ✅ Create enrollment
5. ✅ Pay enrollment fee (Stripe)
6. ✅ Run command: `php artisan enrollments:generate-monthly-payments`
7. ✅ Get pending payments
8. ✅ Create payment intent with `enrollment_payment_id` (auto-links via webhook!)
9. ✅ Verify enrollment_payment status = "paid" automatically

**Reduced from 11 to 9 steps!**

---

### Test Trial Enrollment:
1. ✅ Login
2. ✅ Get trial schedules
3. ✅ Pay trial fee with `trial_fee` type (auto-enrolls via webhook!)
4. ✅ Get student's classes to find enrollment_id
5. ✅ Check trial status
6. ✅ Convert to paid
7. ✅ Run command: `php artisan enrollments:generate-monthly-payments`
8. ✅ Pay monthly (follow regular flow step 7-8)

**Reduced from 8 to 8 steps, but simplified!**

---

## 📞 Support Endpoints

### Check overdue payments:
```http
GET /api/enrollment-payments/overdue
Authorization: Bearer {token}
```

### Get specific payment details:
```http
GET /api/enrollment-payments/{id}
Authorization: Bearer {token}
```

### Check all students in family:
```http
GET /api/profile
Authorization: Bearer {token}
```

---

**Last Updated:** 2025-10-11 ✨ (Simplified Flow)
**Ready for:** Testing & Mobile app integration 🚀

**Note:** Old deprecated endpoints have been removed:
- ❌ `POST /api/enrollment-payments/{id}/pay`
- ❌ `POST /api/enrollment-payments/{id}/link-payment`
- ❌ `POST /api/family/classes/{id}/trial-enroll`
