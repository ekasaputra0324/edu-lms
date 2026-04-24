# Trade Request Payment Flow - Complete Documentation

## 📋 Table of Contents
1. [Overview](#overview)
2. [User Flow (Mobile App)](#user-flow-mobile-app)
3. [Admin Flow (Web Interface)](#admin-flow-web-interface)
4. [API Endpoints Reference](#api-endpoints-reference)
5. [Notification Flow](#notification-flow)
6. [Payment Integration](#payment-integration)
7. [Auto-Enrollment Process](#auto-enrollment-process)
8. [Error Handling](#error-handling)

---

## Overview

Trade Request memungkinkan user untuk request custom pricing dengan menawarkan service/skill sebagai trade. Flow lengkapnya:

```
User Submit Request → Admin Review → Admin Approve/Reject → User Pay → Auto-Enrollment → Monthly Billing
```

---

## User Flow (Mobile App)

### 📱 Step 1: Submit Trade Request

**Endpoint:** `POST /api/trade-requests`

**Headers:**
```
Authorization: Bearer {user_token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "student_id": 123,
  "class_id": 456,
  "enrollment_id": null,  // null untuk new enrollment, isi ID untuk price adjustment
  "request_type": "new_enrollment",  // atau "price_adjustment"
  "amount_can_pay": 50.00,
  "service_skill": "Graphic Design Services",
  "service_details": "I can provide logo design, social media graphics, and marketing materials for your organization. I have 5 years experience in Adobe Creative Suite."
}
```

**Response Success (201):**
```json
{
  "success": true,
  "message": "Trade request submitted successfully. Admin will review your request.",
  "data": {
    "id": 789,
    "student_id": 123,
    "class_id": 456,
    "request_type": "new_enrollment",
    "amount_can_pay": 50.00,
    "service_skill": "Graphic Design Services",
    "service_details": "I can provide logo design...",
    "original_price": 150.00,
    "status": "pending",
    "created_at": "2025-10-16T10:30:00.000000Z",
    "student": {
      "id": 123,
      "first_name": "John",
      "last_name": "Doe"
    },
    "class": {
      "id": 456,
      "name": "Piano Lessons - Intermediate"
    }
  }
}
```

**Response Error (400) - Duplicate Request:**
```json
{
  "success": false,
  "message": "You already have a pending trade request for this student and class",
  "error_code": "DUPLICATE_REQUEST"
}
```

**Response Error (400) - Amount Too High:**
```json
{
  "success": false,
  "message": "Amount you can pay cannot exceed the original class price",
  "original_price": 150.00
}
```

---

### 📱 Step 2: Check Request Status

**Endpoint:** `GET /api/trade-requests`

**Headers:**
```
Authorization: Bearer {user_token}
```

**Query Parameters:**
```
status=pending        // Filter by status
student_id=123       // Filter by student
request_type=new_enrollment
per_page=15          // Pagination
```

**Response Success (200):**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 789,
        "student_id": 123,
        "class_id": 456,
        "request_type": "new_enrollment",
        "amount_can_pay": 50.00,
        "service_skill": "Graphic Design Services",
        "original_price": 150.00,
        "status": "pending",
        "created_at": "2025-10-16T10:30:00.000000Z",
        "student": {...},
        "class": {...}
      }
    ],
    "total": 1,
    "per_page": 15
  }
}
```

---

### 📱 Step 3: View Request Details

**Endpoint:** `GET /api/trade-requests/{id}`

**Headers:**
```
Authorization: Bearer {user_token}
```

**Response Success (200):**
```json
{
  "success": true,
  "data": {
    "id": 789,
    "student_id": 123,
    "class_id": 456,
    "request_type": "new_enrollment",
    "amount_can_pay": 50.00,
    "service_skill": "Graphic Design Services",
    "service_details": "I can provide logo design...",
    "original_price": 150.00,
    "approved_price": null,  // null jika belum approved
    "payment_category": null,
    "status": "pending",
    "reviewed_at": null,
    "reviewer": null,
    "student": {...},
    "class": {...},
    "enrollment": null
  }
}
```

---

### 🔔 Step 4: Receive Notification (Approved)

**Notification Type:** FCM Push Notification

**Notification Payload:**
```json
{
  "title": "Trade Request Approved! ✅",
  "body": "Your trade request for Piano Lessons has been approved at $75/month. Complete payment now!",
  "data": {
    "type": "trade_request_approved",
    "trade_request_id": 789,
    "approved_price": 75.00,
    "payment_category": "monthly",
    "expires_at": "2025-10-23T10:30:00.000000Z",
    "action": "navigate",
    "route": "trade_request_payment",
    "params": {
      "trade_request_id": 789
    }
  }
}
```

**User Action:** Click notification → Navigate to Payment Page

---

### 📱 Step 5: Get Payment Details (After Approval)

**Endpoint:** `GET /api/trade-requests/{id}/payment-details`

**Headers:**
```
Authorization: Bearer {user_token}
```

**Response Success (200):**
```json
{
  "success": true,
  "data": {
    "trade_request": {
      "id": 789,
      "status": "approved",
      "request_type": "new_enrollment",
      "expires_at": "2025-10-23T10:30:00.000000Z",
      "days_until_expiry": 7
    },
    "class": {
      "id": 456,
      "name": "Piano Lessons - Intermediate",
      "description": "Intermediate piano lessons",
      "original_price": 150.00
    },
    "pricing": {
      "original_price": 150.00,
      "approved_price": 75.00,
      "discount_amount": 75.00,
      "discount_percentage": 50.0
    },
    "payment": {
      "amount_to_pay_now": 75.00,
      "payment_category": "monthly",
      "future_payments": "$75.00/month"
    }
  }
}
```

**Response Error (400) - Not Approved:**
```json
{
  "success": false,
  "message": "Trade request is not approved yet",
  "status": "pending"
}
```

**Response Error (400) - Expired:**
```json
{
  "success": false,
  "message": "Trade request approval has expired",
  "expired_at": "2025-10-23T10:30:00.000000Z"
}
```

---

### 💳 Step 6: Create Payment Intent (Stripe)

**Endpoint:** `POST /api/payments/create-payment-intent`

**Headers:**
```
Authorization: Bearer {user_token}
Content-Type: application/json
```

**Request Body (WITH Trade Request):**
```json
{
  "amount": 75.00,
  "currency": "usd",
  "payment_method": "stripe",
  "customer_id": "cus_ABC123",
  "description": "Piano Lessons - Intermediate (Trade Approved)",
  "student_id": 123,
  "class_ids": [456],
  "payment_type": "class_enrollment",
  "trade_request_id": 789  // ⭐ KEY FIELD - Link ke trade request
}
```

**Response Success (200):**
```json
{
  "success": true,
  "data": {
    "client_secret": "pi_ABC123_secret_DEF456",
    "payment_intent_id": "pi_ABC123",
    "payment_record_id": 999,
    "amount": 7500,  // in cents
    "currency": "usd",
    "status": "requires_payment_method",
    "payment_method": "stripe"
  }
}
```

---

### 💳 Step 7: Complete Payment (Stripe SDK)

**Client Side (Flutter):**
```dart
// 1. Initialize Stripe payment
final paymentIntent = await createPaymentIntent(
  tradeRequestId: 789,
  approvedPrice: 75.00,
);

// 2. Present payment sheet
await Stripe.instance.initPaymentSheet(
  paymentSheetParameters: SetupPaymentSheetParameters(
    paymentIntentClientSecret: paymentIntent.clientSecret,
    merchantDisplayName: 'Encore Music School',
    customerId: user.stripeCustomerId,
  ),
);

// 3. Show payment sheet
await Stripe.instance.presentPaymentSheet();

// 4. Payment success → Stripe sends webhook to backend
```

---

### 🎉 Step 8: Auto-Enrollment (Backend Automatic)

**Triggered By:** Stripe Webhook `payment_intent.succeeded`

**Webhook Endpoint:** `POST /api/payments/webhook`

**Process (Automatic):**
1. ✅ Webhook receives payment success
2. ✅ Find payment record by `payment_intent_id`
3. ✅ Check if `trade_request_id` exists
4. ✅ Load trade request and validate status = `approved`
5. ✅ Create enrollment with custom pricing:

```php
Enroll::create([
    'student_id' => 123,
    'class_id' => 456,
    'date' => now(),
    'status' => 'active',
    // Trade-specific fields:
    'trade_request_id' => 789,
    'custom_price' => 75.00,
    'use_custom_price' => true,
    'payment_category' => 'monthly',
]);
```

6. ✅ Mark trade request as `completed`
7. ✅ Send FCM notification to user

**Notification Payload (Enrollment Success):**
```json
{
  "title": "Enrollment Successful! 🎓",
  "body": "You have successfully enrolled in Piano Lessons - Intermediate",
  "data": {
    "type": "enrollment_success",
    "enrollment_id": 1234,
    "class_id": 456,
    "class_name": "Piano Lessons - Intermediate",
    "action": "navigate",
    "route": "class_detail",
    "params": {
      "class_id": 456,
      "enrollment_id": 1234
    }
  }
}
```

---

### 📱 Step 9: View Enrollment Status

**Endpoint:** `GET /api/students/{student_id}`

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 123,
    "first_name": "John",
    "last_name": "Doe",
    "enrollments": [
      {
        "id": 1234,
        "class_id": 456,
        "status": "active",
        "is_trial": false,
        "custom_price": 75.00,
        "use_custom_price": true,
        "payment_category": "monthly",
        "next_payment_due_date": "2025-11-16T00:00:00.000000Z",
        "class": {
          "id": 456,
          "name": "Piano Lessons - Intermediate",
          "monthly_price": 150.00  // Original price
        }
      }
    ]
  }
}
```

---

### 💰 Step 10: Monthly Payment (Auto-Generated)

**System Auto-Generated:** Cron job runs monthly

**Process:**
1. ✅ System generates monthly payment for active enrollments
2. ✅ Uses `enrollment->getEffectivePrice()` → Returns `custom_price` (75.00)
3. ✅ Creates `enrollment_payment` record

**Get Pending Payments:**

**Endpoint:** `GET /api/enrollment-payments/pending`

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 5678,
      "enrollment_id": 1234,
      "billing_month": "2025-11-01",
      "due_date": "2025-11-01",
      "amount": 75.00,  // ⭐ Custom price, NOT original 150.00
      "status": "pending",
      "enrollment": {
        "id": 1234,
        "class": {
          "name": "Piano Lessons - Intermediate"
        }
      }
    }
  ]
}
```

---

## Admin Flow (Web Interface)

### 🖥️ Step 1: View Pending Requests

**URL:** `GET /admin/trade-requests?status=pending`

**View:** Shows list of all pending trade requests

---

### 🖥️ Step 2: View Request Details

**URL:** `GET /admin/trade-requests/{id}`

**View:** Shows complete request information:
- Student info
- Class info
- Trade proposal (3 questions)
- Timeline

---

### 🖥️ Step 3: Approve Request

**URL:** `GET /admin/trade-requests/{id}/approve-form`

**Form Submit:** `POST /admin/trade-requests/{id}/approve`

**Form Data:**
```
approved_price: 75.00
payment_category: monthly
admin_notes: "Approved based on excellent design portfolio"
```

**Process:**
1. ✅ Validate approved_price ≤ original_price
2. ✅ Update trade request:
   - status = 'approved'
   - approved_price = 75.00
   - payment_category = 'monthly'
   - expires_at = now() + 7 days
   - reviewed_by = admin->id
   - reviewed_at = now()
3. ✅ Send FCM notification to user
4. ✅ Redirect to detail page with success message

---

### 🖥️ Step 4: Reject Request

**URL:** `GET /admin/trade-requests/{id}/reject-form`

**Form Submit:** `POST /admin/trade-requests/{id}/reject`

**Form Data:**
```
rejection_reason: "The requested discount is too high for the services offered..."
```

**Process:**
1. ✅ Update trade request:
   - status = 'rejected'
   - rejection_reason = "..."
   - reviewed_by = admin->id
   - reviewed_at = now()
2. ✅ Send FCM notification to user
3. ✅ Redirect to detail page with success message

---

## API Endpoints Reference

### User Endpoints (Mobile App)

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | `/api/trade-requests` | Submit new trade request | ✅ Bearer |
| GET | `/api/trade-requests` | List user's trade requests | ✅ Bearer |
| GET | `/api/trade-requests/{id}` | View request details | ✅ Bearer |
| GET | `/api/trade-requests/{id}/payment-details` | Get payment info after approval | ✅ Bearer |
| POST | `/api/trade-requests/{id}/cancel` | Cancel pending request | ✅ Bearer |

### Payment Endpoints

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | `/api/payments/create-payment-intent` | Create payment (with trade_request_id) | ✅ Bearer |
| POST | `/api/payments/webhook` | Stripe webhook (public) | ❌ Public |
| GET | `/api/payments/history` | Payment history | ✅ Bearer |

### Admin Endpoints (Web)

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/admin/trade-requests` | List all trade requests | ✅ Admin |
| GET | `/admin/trade-requests/{id}` | View request details | ✅ Admin |
| GET | `/admin/trade-requests/{id}/approve-form` | Show approval form | ✅ Admin |
| POST | `/admin/trade-requests/{id}/approve` | Approve request | ✅ Admin |
| GET | `/admin/trade-requests/{id}/reject-form` | Show rejection form | ✅ Admin |
| POST | `/admin/trade-requests/{id}/reject` | Reject request | ✅ Admin |
| GET | `/admin/trade-requests/export` | Export to CSV | ✅ Admin |

---

## Notification Flow

### 📧 Notification 1: Request Submitted

**Trigger:** User submits trade request

**Recipient:** Admin (email/dashboard notification)

**Content:**
```
Subject: New Trade Request #789
Body: A new trade request has been submitted by John Doe for Piano Lessons - Intermediate.
      Amount can pay: $75.00 (50% discount requested)
      Service: Graphic Design Services

Action: Review Request [Link]
```

---

### 📧 Notification 2: Request Approved

**Trigger:** Admin approves trade request

**Recipient:** User (FCM push notification + email)

**FCM Notification:**
```json
{
  "title": "Trade Request Approved! ✅",
  "body": "Your trade request for Piano Lessons has been approved at $75/month. Complete payment within 7 days.",
  "data": {
    "type": "trade_request_approved",
    "trade_request_id": 789,
    "approved_price": 75.00,
    "expires_at": "2025-10-23T10:30:00.000000Z",
    "action": "navigate",
    "route": "trade_request_payment"
  }
}
```

**Email:**
```
Subject: Your Trade Request Has Been Approved!

Hi John,

Great news! Your trade request for Piano Lessons - Intermediate has been approved.

Approved Price: $75.00/month (was $150.00/month)
Your Savings: $75.00/month (50% off)

Please complete your payment within 7 days to secure your enrollment.

[Complete Payment Button]

Thank you,
Encore Music School
```

---

### 📧 Notification 3: Request Rejected

**Trigger:** Admin rejects trade request

**Recipient:** User (FCM push notification + email)

**FCM Notification:**
```json
{
  "title": "Trade Request Update",
  "body": "Your trade request for Piano Lessons was not approved. Tap to view reason.",
  "data": {
    "type": "trade_request_rejected",
    "trade_request_id": 789,
    "action": "navigate",
    "route": "trade_request_detail"
  }
}
```

---

### 📧 Notification 4: Enrollment Success

**Trigger:** Payment successful + Auto-enrollment created

**Recipient:** User (FCM push notification + email)

**FCM Notification:**
```json
{
  "title": "Enrollment Successful! 🎓",
  "body": "You have successfully enrolled in Piano Lessons - Intermediate",
  "data": {
    "type": "enrollment_success",
    "enrollment_id": 1234,
    "class_id": 456,
    "action": "navigate",
    "route": "class_detail"
  }
}
```

---

### 📧 Notification 5: Approval Expiring Soon

**Trigger:** Cron job (24 hours before expiry)

**Recipient:** User (FCM push notification + email)

**FCM Notification:**
```json
{
  "title": "Trade Approval Expiring Soon ⏰",
  "body": "Your approved trade request expires in 24 hours. Complete payment now!",
  "data": {
    "type": "trade_request_expiring",
    "trade_request_id": 789,
    "expires_at": "2025-10-23T10:30:00.000000Z",
    "action": "navigate",
    "route": "trade_request_payment"
  }
}
```

---

### 📧 Notification 6: Approval Expired

**Trigger:** Cron job marks approval as expired

**Recipient:** User (FCM push notification + email)

**FCM Notification:**
```json
{
  "title": "Trade Approval Expired",
  "body": "Your trade request approval has expired. You can submit a new request.",
  "data": {
    "type": "trade_request_expired",
    "trade_request_id": 789,
    "action": "navigate",
    "route": "trade_requests"
  }
}
```

---

## Payment Integration

### Scenario 1: New Enrollment with Trade

```
1. User submits trade request
2. Admin approves with price: $75/month
3. User clicks "Pay Now"
4. App calls: POST /api/payments/create-payment-intent
   {
     "amount": 75.00,
     "trade_request_id": 789,  // ⭐ Links to trade request
     "class_ids": [456],
     "payment_type": "class_enrollment"
   }
5. Stripe payment sheet shown
6. User completes payment
7. Webhook triggered → Auto-enrollment with custom_price: 75.00
8. Future monthly payments use $75.00 (not $150.00)
```

### Scenario 2: Price Adjustment for Existing Enrollment

```
1. User already enrolled in class ($150/month)
2. User submits trade request with request_type: "price_adjustment"
3. Admin approves with new price: $75/month
4. User pays adjustment fee (if any)
5. System updates enrollment:
   - custom_price = 75.00
   - use_custom_price = true
6. Next month's payment = $75.00 (not $150.00)
```

---

## Auto-Enrollment Process

### Backend Process (PaymentController.php:690-833)

```php
// Triggered by Stripe webhook: payment_intent.succeeded
private function processClassEnrollment(Payment $payment): void
{
    // 1. Check for trade request
    if ($payment->trade_request_id) {
        $tradeRequest = TradeRequest::find($payment->trade_request_id);

        // 2. Validate approved
        if ($tradeRequest && $tradeRequest->isApproved()) {

            // 3. Create enrollment with custom pricing
            $enroll = Enroll::create([
                'student_id' => $payment->student_id,
                'class_id' => $payment->class_id,
                'date' => now(),
                'status' => 'active',
                // Trade fields:
                'trade_request_id' => $tradeRequest->id,
                'custom_price' => $tradeRequest->approved_price,
                'use_custom_price' => true,
                'payment_category' => $tradeRequest->payment_category,
            ]);

            // 4. Mark trade request as completed
            $tradeRequest->markAsCompleted($enroll->id, $payment->id);

            // 5. Send notification
            // FCM notification sent here...
        }
    }
}
```

---

## Error Handling

### Error 1: Duplicate Request

**When:** User submits duplicate trade request

**Response:**
```json
{
  "success": false,
  "message": "You already have a pending trade request for this student and class",
  "error_code": "DUPLICATE_REQUEST"
}
```

**User Action:** Cancel previous request first, or wait for review

---

### Error 2: Approval Expired

**When:** User tries to pay after 7 days

**Response:**
```json
{
  "success": false,
  "message": "Trade request approval has expired",
  "expired_at": "2025-10-23T10:30:00.000000Z"
}
```

**User Action:** Submit new trade request

---

### Error 3: Payment Failed

**When:** Stripe payment fails

**Process:**
1. ✅ Payment marked as `failed`
2. ✅ Trade request stays `approved`
3. ✅ User can retry payment
4. ✅ Approval still valid until expiry date

---

### Error 4: Amount Exceeds Original

**When:** User requests amount > original price

**Response:**
```json
{
  "success": false,
  "message": "Amount you can pay cannot exceed the original class price",
  "original_price": 150.00
}
```

---

## Status Flow Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                     TRADE REQUEST LIFECYCLE                  │
└─────────────────────────────────────────────────────────────┘

User Submits
     │
     ▼
┌──────────┐
│ PENDING  │ ◄─── Can be cancelled by user
└────┬─────┘
     │
     ├─────► Admin Review
     │
     ├────► ┌───────────┐
     │      │ APPROVED  │ ◄─── 7-day expiry timer starts
     │      └─────┬─────┘
     │            │
     │            ├────► User pays within 7 days
     │            │           │
     │            │           ▼
     │            │      ┌────────────┐
     │            │      │ COMPLETED  │ ◄─── Enrollment created
     │            │      └────────────┘
     │            │
     │            └────► 7 days pass
     │                        │
     │                        ▼
     │                   ┌──────────┐
     │                   │ EXPIRED  │
     │                   └──────────┘
     │
     └────► ┌───────────┐
            │ REJECTED  │
            └───────────┘
```

---

## Quick Reference

### Key Database Tables

1. **trade_requests** - Stores all trade request data
2. **payments** - Links to trade_request_id
3. **enrolls** - Stores custom_price from approved trade

### Key API Calls (User Journey)

1. Submit: `POST /api/trade-requests`
2. Check Status: `GET /api/trade-requests`
3. Get Payment Info: `GET /api/trade-requests/{id}/payment-details`
4. Pay: `POST /api/payments/create-payment-intent` (with trade_request_id)
5. Check Enrollment: `GET /api/students/{id}`

### Key Fields to Track

- `trade_request_id` - Links payment to trade request
- `custom_price` - Overrides class monthly_price
- `use_custom_price` - Boolean flag
- `payment_category` - 'monthly' or 'one_time'
- `approved_price` - Admin-set price
- `expires_at` - 7-day deadline

---

## Testing Checklist

- [ ] Submit trade request successfully
- [ ] Check duplicate prevention
- [ ] Admin approve with custom price
- [ ] Admin reject with reason
- [ ] User receives FCM notification (approved)
- [ ] User receives FCM notification (rejected)
- [ ] Get payment details after approval
- [ ] Create payment intent with trade_request_id
- [ ] Complete Stripe payment
- [ ] Verify auto-enrollment with custom_price
- [ ] Verify monthly payment uses custom_price
- [ ] Test approval expiry (7 days)
- [ ] Test notification for expiring soon
- [ ] Export CSV from admin panel

---

## Support & Troubleshooting

**Issue:** Payment created but no enrollment

**Solution:** Check webhook logs in Stripe dashboard

**Issue:** Monthly payment using original price instead of custom price

**Solution:** Verify enrollment has `use_custom_price = true` and `custom_price` is set

**Issue:** Trade request expired too early

**Solution:** Check `expires_at` calculation in TradeRequest model (should be +7 days from approval)

---

**Last Updated:** 2025-10-16
**Version:** 1.0.0
