# 🧪 Trial Enrollment Feature - Testing Guide

**Feature:** Trial Enrollment with Conversion to Paid Enrollment

**Status:** ✅ Ready for Testing

**Last Updated:** 2025-10-16

---

## 📋 Pre-requisites

Before testing, ensure:

1. ✅ Migrations have been run:
   ```bash
   php artisan migrate
   ```

2. ✅ Database schema verified:
   - `enrolls.status` enum includes: `'trial'` and `'trial_completed'`
   - `payments.convert_trial_enrollment_id` column exists with FK to `enrolls.id`

3. ✅ Test data available:
   - At least one user account with login credentials
   - At least one family with students
   - At least one class with `trial_price` set
   - At least one schedule for the class

---

## 🔄 Flow Overview

### **NEW Flow:**
```
1. Pay trial_fee → Creates enrollment with status='trial'
2. Student attends trial lesson
3. Pay full class price with convert_trial_enrollment_id → Updates status to 'active'
```

### **Key Changes:**
- Trial enrollments have `status='trial'` (not 'active')
- Conversion requires payment with `convert_trial_enrollment_id`
- Trial history preserved with `is_trial=true` even after conversion

---

## 🧪 Test Scenarios

### **Scenario 1: Trial Enrollment (Happy Path)**

#### Step 1.1: Login
```http
POST /api/login
Content-Type: application/json

{
  "email": "parent@example.com",
  "password": "password"
}
```

**Expected Response:**
```json
{
  "success": true,
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

**✓ Save the token for subsequent requests**

---

#### Step 1.2: Get Available Trial Schedules
```http
GET /api/family/classes/{class_id}/trial-schedules
Authorization: Bearer {token}
```

**Example:**
```http
GET /api/family/classes/5/trial-schedules
```

**Expected Response:**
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
        "date": "2025-10-20",
        "start_time": "10:00",
        "end_time": "11:00"
      }
    ]
  }
}
```

**✓ Save class_id (5) and schedule_id (201)**

---

#### Step 1.3: Pay Trial Fee (Creates Trial Enrollment)
```http
POST /api/payments/create-payment-intent
Authorization: Bearer {token}
Content-Type: application/json

{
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

**Expected Response:**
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

**✓ Complete payment via Stripe SDK**
**✓ Webhook will auto-create enrollment with status='trial'**

---

#### Step 1.4: Verify Trial Enrollment Created
```http
GET /api/students/{student_id}/classes
Authorization: Bearer {token}
```

**Example:**
```http
GET /api/students/102/classes
```

**Expected Response:**
```json
{
  "success": true,
  "data": [
    {
      "enrollment_id": 502,
      "class_id": 5,
      "class_name": "Piano Beginner",
      "status": "trial",
      "is_trial": true,
      "trial_lessons_attended": 0,
      "trial_lessons_allowed": 1,
      "trial_schedule_id": 201
    }
  ]
}
```

**✅ Verify: status = 'trial', is_trial = true**
**✓ Save enrollment_id (502)**

---

#### Step 1.5: Check Trial Status
```http
GET /api/family/enrollments/{enrollment_id}/trial-status
Authorization: Bearer {token}
```

**Example:**
```http
GET /api/family/enrollments/502/trial-status
```

**Expected Response:**
```json
{
  "success": true,
  "data": {
    "enrollment_id": 502,
    "status": "trial",
    "is_trial": true,
    "trial_started_at": "2025-10-16 10:00:00",
    "trial_lessons_attended": 0,
    "trial_lessons_allowed": 1,
    "trial_converted_at": null,
    "can_convert": false,
    "class": {
      "id": 5,
      "name": "Piano Beginner"
    }
  }
}
```

**✅ Verify: can_convert = false (student hasn't attended yet)**

---

#### Step 1.6: Simulate Student Attendance

**Note:** Instructor marks attendance via web interface. For testing, you can manually update:

```sql
UPDATE enrolls
SET trial_lessons_attended = 1
WHERE id = 502;
```

Or use API (if available):
```http
POST /api/instructor/attendance/mark
Authorization: Bearer {instructor_token}

{
  "enrollment_id": 502,
  "date": "2025-10-20",
  "status": "present"
}
```

---

#### Step 1.7: Check Trial Status After Attendance
```http
GET /api/family/enrollments/502/trial-status
Authorization: Bearer {token}
```

**Expected Response:**
```json
{
  "success": true,
  "data": {
    "enrollment_id": 502,
    "status": "trial",
    "trial_lessons_attended": 1,
    "trial_lessons_allowed": 1,
    "can_convert": true
  }
}
```

**✅ Verify: can_convert = true (now ready to convert!)**

---

#### Step 1.8: Convert Trial to Paid Enrollment
```http
POST /api/payments/create-payment-intent
Authorization: Bearer {token}
Content-Type: application/json

{
  "amount": 150.00,
  "currency": "usd",
  "payment_type": "class_enrollment",
  "payment_method": "stripe",
  "description": "Convert trial to paid enrollment - Piano Beginner",
  "student_id": 102,
  "class_id": 5,
  "convert_trial_enrollment_id": 502
}
```

**Expected Response:**
```json
{
  "success": true,
  "data": {
    "payment_record_id": 1005,
    "client_secret": "pi_xxx_secret_yyy",
    "amount": 150.00
  }
}
```

**✓ Complete payment via Stripe SDK**
**✓ Webhook will update enrollment status from 'trial' to 'active'**
**✓ FCM notification sent to user**

---

#### Step 1.9: Verify Conversion Success
```http
GET /api/family/enrollments/502/trial-status
Authorization: Bearer {token}
```

**Expected Response:**
```json
{
  "success": true,
  "data": {
    "enrollment_id": 502,
    "status": "active",
    "is_trial": true,
    "trial_converted_at": "2025-10-16 15:30:00",
    "can_convert": false
  }
}
```

**✅ Verify:**
- `status = 'active'` (converted!)
- `is_trial = true` (history preserved)
- `trial_converted_at` is set

---

### **Scenario 2: Validation Testing**

#### Test 2.1: Prevent Duplicate Trial
```http
POST /api/payments/create-payment-intent
Content-Type: application/json

{
  "amount": 25.00,
  "payment_type": "trial_fee",
  "student_id": 102,
  "class_id": 5,
  "trial_schedule_id": 201
}
```

**Expected Response:**
```json
{
  "success": false,
  "message": "This student has already trialed this class. Trial is only allowed once per class.",
  "error_code": "ALREADY_TRIALED"
}
```

**✅ Status: 400 Bad Request**

---

#### Test 2.2: Missing trial_schedule_id
```http
POST /api/payments/create-payment-intent
Content-Type: application/json

{
  "amount": 25.00,
  "payment_type": "trial_fee",
  "student_id": 102,
  "class_id": 5
}
```

**Expected Response:**
```json
{
  "success": false,
  "message": "The trial schedule id field is required when payment type is trial_fee.",
  "errors": {
    "trial_schedule_id": ["The trial schedule id field is required when payment type is trial_fee."]
  }
}
```

**✅ Status: 422 Unprocessable Entity**

---

#### Test 2.3: Invalid convert_trial_enrollment_id
```http
POST /api/payments/create-payment-intent
Content-Type: application/json

{
  "amount": 150.00,
  "payment_type": "class_enrollment",
  "student_id": 102,
  "class_id": 5,
  "convert_trial_enrollment_id": 99999
}
```

**Expected Response:**
```json
{
  "success": false,
  "message": "Trial enrollment not found.",
  "error_code": "TRIAL_ENROLLMENT_NOT_FOUND"
}
```

**✅ Status: 404 Not Found**

---

#### Test 2.4: Convert Non-Trial Enrollment
```http
POST /api/payments/create-payment-intent
Content-Type: application/json

{
  "amount": 150.00,
  "payment_type": "class_enrollment",
  "convert_trial_enrollment_id": 501
}
```

**Where enrollment 501 has status='active' (not 'trial')**

**Expected Response:**
```json
{
  "success": false,
  "message": "This enrollment is not a trial enrollment.",
  "error_code": "NOT_TRIAL_ENROLLMENT"
}
```

**✅ Status: 400 Bad Request**

---

#### Test 2.5: Duplicate Trial Conversion
```http
POST /api/payments/create-payment-intent
Content-Type: application/json

{
  "amount": 150.00,
  "payment_type": "class_enrollment",
  "convert_trial_enrollment_id": 502
}
```

**Where enrollment 502 already converted (trial_converted_at is set)**

**Expected Response:**
```json
{
  "success": false,
  "message": "This trial has already been converted to paid enrollment.",
  "error_code": "TRIAL_ALREADY_CONVERTED"
}
```

**✅ Status: 400 Bad Request**

---

### **Scenario 3: Backward Compatibility**

#### Test 3.1: Regular Enrollment Still Works
```http
POST /api/enrollments/create
Content-Type: application/json

{
  "student_id": 101,
  "class_id": 5,
  "enrollment_date": "2025-10-16"
}
```

**Expected Response:**
```json
{
  "success": true,
  "data": {
    "enrollment_id": 503,
    "student_id": 101,
    "class_id": 5,
    "status": "active",
    "is_trial": false
  }
}
```

**✅ Verify: status = 'active', is_trial = false (regular enrollment)**

---

#### Test 3.2: Existing Active Enrollments Unaffected
```sql
-- Run query to verify existing enrollments
SELECT id, student_id, class_id, status, is_trial
FROM enrolls
WHERE status = 'active' AND is_trial = false;
```

**✅ Verify: All existing active enrollments remain unchanged**

---

## 📊 Database Verification

### Check Trial Enrollments
```sql
-- All trial enrollments
SELECT id, student_id, class_id, status, is_trial, trial_converted_at
FROM enrolls
WHERE is_trial = true;

-- Active trials (not yet converted)
SELECT id, student_id, class_id, status
FROM enrolls
WHERE status = 'trial';

-- Converted trials
SELECT id, student_id, class_id, status, trial_converted_at
FROM enrolls
WHERE is_trial = true AND trial_converted_at IS NOT NULL;
```

### Check Conversion Payments
```sql
-- Payments used for trial conversion
SELECT id, amount, student_id, class_id, convert_trial_enrollment_id, status
FROM payments
WHERE convert_trial_enrollment_id IS NOT NULL;
```

---

## 🐛 Common Issues & Solutions

### Issue 1: Migration Failed with "Data truncated"
**Cause:** Existing enrollments have status values not in new enum

**Solution:**
```bash
# Fix data first
php artisan tinker
> DB::statement("UPDATE enrolls SET status = 'inactive' WHERE status = 'completed'");

# Then run migration
php artisan migrate
```

---

### Issue 2: Webhook Not Creating Enrollment
**Cause:** Webhook handler not processing trial_fee payments

**Check:**
```php
// In PaymentController@handleSuccessfulPayment
if ($payment->payment_type === 'trial_fee') {
    $this->processTrialEnrollment($payment);
}
```

**Verify:**
```bash
tail -f storage/logs/laravel.log | grep "Trial enrollment"
```

---

### Issue 3: Conversion Not Updating Status
**Cause:** convertTrialToPaid() method not updating status

**Check:**
```php
// In Enroll model
public function convertTrialToPaid(): void
{
    $this->update([
        'status' => 'active',  // Must be 'active' not 'is_trial => false'
        'trial_converted_at' => now(),
    ]);

    $this->setupMonthlyBilling();
}
```

---

## ✅ Test Checklist

- [ ] ✅ Migrations run successfully
- [ ] ✅ Database schema verified
- [ ] ✅ Trial enrollment created with status='trial'
- [ ] ✅ Validation prevents duplicate trials
- [ ] ✅ Validation requires trial_schedule_id for trial_fee
- [ ] ✅ Validation prevents invalid trial conversions
- [ ] ✅ Trial conversion updates status to 'active'
- [ ] ✅ Trial history preserved (is_trial=true)
- [ ] ✅ FCM notification sent on conversion
- [ ] ✅ Monthly billing set up after conversion
- [ ] ✅ Regular enrollments still work (backward compatibility)
- [ ] ✅ Existing active enrollments unaffected

---

## 🚀 Ready for Production!

Once all tests pass:

1. ✅ Update API documentation (PAYMENT_API_FLOW.md)
2. ✅ Notify mobile app team about new flow
3. ✅ Set up monitoring for trial conversions
4. ✅ Configure FCM notifications
5. ✅ Enable feature flag (if applicable)

---

## 📞 Support

If issues occur:
1. Check logs: `tail -f storage/logs/laravel.log`
2. Verify database: Run test script `php tests/trial_enrollment_test.php`
3. Check webhook logs in Stripe dashboard
4. Contact backend team

---

**Testing completed by:** _____________

**Date:** _____________

**All tests passed:** ☐ Yes  ☐ No

**Notes:**
_________________________________________________________________
_________________________________________________________________
