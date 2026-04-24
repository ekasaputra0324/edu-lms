# 🚀 Stripe API Documentation - Encore API

## 📋 Overview
Dokumentasi lengkap untuk semua Stripe payment endpoints dalam Encore API system.

## 🔐 Authentication
Semua endpoint **kecuali webhook** memerlukan Bearer token yang didapat dari login.

```http
Authorization: Bearer your_jwt_token_here
```

---

## 📚 API Endpoints

### 1. 👤 Create Customer
Membuat customer baru di Stripe untuk menyimpan informasi pembayaran.

**Endpoint:** `POST /api/payments/create-customer`  
**Auth:** Required ✅

#### Request Body:
```json
{
    "email": "customer@example.com",      // Required
    "name": "John Doe",                   // Required
    "phone": "+1234567890",               // Optional
    "metadata": {                         // Optional
        "user_id": "123",
        "source": "mobile_app"
    }
}
```

#### Success Response (200):
```json
{
    "success": true,
    "data": {
        "customer_id": "cus_xxxxxxxxxxxxx",
        "email": "customer@example.com",
        "name": "John Doe"
    }
}
```

#### Error Response (422):
```json
{
    "message": "The email field is required.",
    "errors": {
        "email": ["The email field is required."]
    }
}
```

---

### 2. 💳 Create Payment Intent
Membuat payment intent untuk memproses pembayaran.

**Endpoint:** `POST /api/payments/create-payment-intent`  
**Auth:** Required ✅

#### Request Body:
```json
{
    "amount": 25.99,                      // Required (decimal format)
    "currency": "usd",                    // Required (usd, idr, eur, gbp)
    "customer_id": "cus_xxxxxxxxxxxxx",   // Optional (but recommended)
    "description": "Class enrollment",    // Optional
    "metadata": {                         // Optional
        "class_id": "456",
        "student_id": "789",
        "enrollment_type": "monthly"
    },
    "student_id": 123,                    // Optional - ID student yang akan enroll
    "class_ids": [456, 789],              // Optional - Array ID classes yang dibeli
    "payment_type": "class_enrollment"    // Optional - Type of payment
}
```

#### Success Response (200):
```json
{
    "success": true,
    "data": {
        "client_secret": "pi_xxxxxxxxxxxxx_secret_xxxxxxxxxxxxx",
        "payment_intent_id": "pi_xxxxxxxxxxxxx",
        "payment_record_id": 1,           // ID record di database lokal
        "amount": 2599,                   // Amount in cents
        "currency": "usd",
        "status": "requires_payment_method"
    }
}
```

#### Validation Rules:
- `amount`: Minimum 0.50, Maximum 100,000
- `currency`: Must be one of: usd, idr, eur, gbp
- `description`: Maximum 1000 characters

---

### 3. 🔑 Create Ephemeral Key
Membuat ephemeral key untuk operasi client-side yang aman.

**Endpoint:** `POST /api/payments/create-ephemeral-key`  
**Auth:** Required ✅

#### Request Body:
```json
{
    "customer_id": "cus_xxxxxxxxxxxxx"    // Required
}
```

#### Success Response (200):
```json
{
    "success": true,
    "data": {
        "id": "ephkey_xxxxxxxxxxxxx",
        "secret": "ek_test_xxxxxxxxxxxxx",
        "created": 1692123456
    }
}
```

**⚠️ Note:** Stripe API version diambil dari server-side untuk keamanan.

---

### 4. 📊 Get Payment History
Mendapatkan riwayat pembayaran user yang sedang login.

**Endpoint:** `GET /api/payments/history`  
**Auth:** Required ✅

#### Query Parameters:
```
?status=succeeded           // Optional: filter by status
&student_id=123            // Optional: filter by student
&page=1                    // Optional: pagination
&per_page=15               // Optional: items per page
```

#### Success Response (200):
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "stripe_payment_intent_id": "pi_xxxxxxxxxxxxx",
                "amount": "25.99",
                "currency": "usd",
                "description": "Class enrollment",
                "status": "succeeded",
                "payment_type": "class_enrollment",
                "paid_at": "2024-08-14T10:30:00.000000Z",
                "payment_method_type": "card",
                "card_brand": "visa",
                "card_last4": "4242",
                "card_country": "US",
                "card_funding": "credit",
                "card_expiry": "12/2025",
                "payment_method_display": "Visa ****4242",
                "receipt_url": "https://pay.stripe.com/receipts/...",
                "student": {
                    "id": 123,
                    "first_name": "John",
                    "last_name": "Doe"
                },
                "items": [
                    {
                        "id": 1,
                        "item_name": "Math Class",
                        "unit_price": "25.99",
                        "quantity": 1,
                        "class": {
                            "id": 456,
                            "name": "Math Class",
                            "description": "Basic mathematics"
                        }
                    }
                ]
            }
        ],
        "per_page": 15,
        "total": 1
    }
}
```

---

### 5. 📋 Get Payment Details
Mendapatkan detail pembayaran berdasarkan ID.

**Endpoint:** `GET /api/payments/{id}`  
**Auth:** Required ✅

#### Success Response (200):
```json
{
    "success": true,
    "data": {
        "id": 1,
        "stripe_payment_intent_id": "pi_xxxxxxxxxxxxx",
        "amount": "25.99",
        "currency": "usd",
        "description": "Class enrollment",
        "status": "succeeded",
        "payment_type": "class_enrollment",
        "paid_at": "2024-08-14T10:30:00.000000Z",
        "payment_method_type": "card",
        "card_brand": "visa",
        "card_last4": "4242",
        "card_country": "US",
        "card_funding": "credit",
        "card_exp_month": 12,
        "card_exp_year": 2025,
        "card_expiry": "12/2025",
        "payment_method_display": "Visa ****4242",
        "receipt_url": "https://pay.stripe.com/receipts/acct_xxxxx/ch_xxxxx/rcpt_xxxxx",
        "metadata": {
            "enrollment_type": "monthly"
        },
        "student": {
            "id": 123,
            "first_name": "John",
            "last_name": "Doe"
        },
        "family": {
            "id": 456,
            "guardians_name": "Jane Doe"
        },
        "items": [
            {
                "id": 1,
                "item_type": "class",
                "item_name": "Math Class",
                "unit_price": "25.99",
                "quantity": 1,
                "total_price": "25.99",
                "class": {
                    "id": 456,
                    "name": "Math Class",
                    "cost": "25.99"
                }
            }
        ]
    }
}
```

---

### 6. 🔗 Stripe Webhook
Endpoint untuk menerima event dari Stripe.

**Endpoint:** `POST /api/payments/webhook`  
**Auth:** Not Required ❌ (Public endpoint)

#### Headers:
```http
Content-Type: application/json
Stripe-Signature: t=1692123456,v1=xxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

#### Webhook Event Body (Example):
```json
{
    "id": "evt_xxxxxxxxxxxxx",
    "object": "event",
    "api_version": "2024-04-10",
    "created": 1692123456,
    "data": {
        "object": {
            "id": "pi_xxxxxxxxxxxxx",
            "object": "payment_intent",
            "amount": 2599,
            "currency": "usd",
            "status": "succeeded"
        }
    },
    "livemode": false,
    "pending_webhooks": 1,
    "request": {
        "id": "req_xxxxxxxxxxxxx",
        "idempotency_key": null
    },
    "type": "payment_intent.succeeded"
}
```

#### Success Response (200):
```json
{
    "success": true
}
```

#### Supported Event Types:
- `payment_intent.succeeded`
- `payment_intent.payment_failed`
- `customer.created`
- `invoice.payment_succeeded`
- `invoice.payment_failed`

---

## 🔄 Complete Payment Flow

### Step 1: Authentication
```http
POST /api/login
Content-Type: application/json

{
    "email": "your_email@example.com",
    "password": "your_password"
}
```

### Step 2: Create Customer
```http
POST /api/payments/create-customer
Authorization: Bearer {token}
Content-Type: application/json

{
    "email": "student@example.com",
    "name": "Student Name"
}
```

### Step 3: Create Payment Intent
```http
POST /api/payments/create-payment-intent
Authorization: Bearer {token}
Content-Type: application/json

{
    "amount": 50.00,
    "currency": "usd",
    "customer_id": "{customer_id}",
    "description": "Class enrollment"
}
```

### Step 4: Create Ephemeral Key (untuk mobile)
```http
POST /api/payments/create-ephemeral-key
Authorization: Bearer {token}
Content-Type: application/json

{
    "customer_id": "{customer_id}"
}
```

---

## 🚨 Error Handling

### Common Error Codes:

| Code | Description | Example |
|------|-------------|---------|
| 401 | Unauthorized | Missing or invalid Bearer token |
| 422 | Validation Error | Invalid amount, currency, or required fields |
| 500 | Server Error | Stripe API error or server configuration issue |

### Error Response Format:
```json
{
    "success": false,
    "message": "Error description",
    "error": "Detailed error message"
}
```

---

## 🧪 Testing dengan Postman

### 1. Import Collection
- Import file `postman_stripe_collection.json` ke Postman

### 2. Set Environment Variables
- `base_url`: `http://localhost:8000` (atau domain Anda)
- `bearer_token`: Token dari login endpoint
- `customer_id`: ID customer dari create customer endpoint

### 3. Test Card Numbers (Stripe Test Mode)
```
Success: 4242424242424242 (Visa)
Decline: 4000000000000002 (Generic decline)
3D Secure: 4000000000003220 (3D Secure required)
Mastercard: 5555555555554444
Amex: 378282246310005
Debit Card: 4000056655665556
```

---

## 🔧 Environment Setup

### Required Environment Variables:
```env
STRIPE_PUBLIC_KEY=pk_test_your_public_key
STRIPE_SECRET_KEY=sk_test_your_secret_key  
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret
STRIPE_API_VERSION=2024-04-10
```

### Webhook Setup di Stripe Dashboard:
1. Go to Stripe Dashboard > Developers > Webhooks
2. Add endpoint: `https://yourdomain.com/api/payments/webhook`
3. Select events: `payment_intent.*`, `customer.*`, `invoice.*`
4. Copy webhook signing secret ke `.env`

---

## 🗄️ Database Integration

Sistem sekarang terintegrasi penuh dengan database existing untuk menyimpan:

### **Payment Records** (`payments` table):
- Stripe payment intent ID & customer ID
- Customer info (user_id, family_id, student_id)
- Payment status (pending, succeeded, failed, etc.)
- Payment type (class_enrollment, registration_fee, etc.)
- **Payment Method Details:**
  - Payment method type (card, bank_account, etc.)
  - Card brand (visa, mastercard, amex, etc.)
  - Card last 4 digits & expiry
  - Card country & funding type (credit/debit)
  - Bank name (for bank transfers)
  - Stripe receipt URL
- Timestamp paid_at, failed_at

### **Payment Items** (`payment_items` table):
- Detail item yang dibeli (classes)
- Harga per item dan total
- Relasi ke tabel `classes`

### **Auto Enrollment**:
- Otomatis enroll student ke class setelah payment succeeded
- Update status enrollment di tabel `enrolls`
- Real-time webhook processing

### **Payment Method Tracking**:
- **Card Payments**: Brand (Visa/Mastercard), last 4 digits, expiry, country, funding type
- **Bank Transfers**: Bank name, account type
- **Digital Wallets**: Apple Pay, Google Pay detection
- **Receipt URLs**: Direct link to Stripe receipt
- **Formatted Display**: "Visa ****4242", "Bank: Chase", etc.

### **API Endpoints Tersedia:**

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| `POST` | `/api/payments/create-customer` | ✅ | Buat customer Stripe |
| `POST` | `/api/payments/create-payment-intent` | ✅ | Buat payment intent + simpan ke DB |
| `POST` | `/api/payments/create-ephemeral-key` | ✅ | Buat ephemeral key |
| `GET` | `/api/payments/history` | ✅ | Riwayat pembayaran user |
| `GET` | `/api/payments/{id}` | ✅ | Detail pembayaran |
| `POST` | `/api/payments/webhook` | ❌ | Webhook dari Stripe + update DB |

---

## 📝 Notes

- **Amount Format**: Gunakan decimal (25.99), sistem otomatis convert ke cents
- **Currency Support**: USD, IDR, EUR, GBP
- **Security**: Webhook signature selalu diverifikasi
- **Logging**: Semua events dan errors tercatat di log
- **Rate Limiting**: Webhook endpoint tidak ada rate limit
- **Database**: Semua payment tersimpan dengan relasi ke users, students, classes
- **Auto Enrollment**: Student otomatis di-enroll ke class setelah payment sukses

---

## 🆘 Troubleshooting

### "Invalid signature" error:
- Pastikan `STRIPE_WEBHOOK_SECRET` benar
- Check Stripe-Signature header format

### "Authentication failed" error:  
- Pastikan Bearer token valid dan tidak expired
- Check JWT configuration

### "Validation error" error:
- Check required fields dan format data
- Pastikan amount >= 0.50 dan currency valid

---

*Happy coding! 🚀*
