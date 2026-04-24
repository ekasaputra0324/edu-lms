# 💳 Stripe Payment Flow Guide - Encore API

## 🔐 Keamanan Data Kartu

**PENTING**: Data kartu **TIDAK PERNAH** dikirim ke backend kita. Semua handling kartu dilakukan di client-side dengan Stripe Elements untuk keamanan PCI compliance.

---

## 🔄 Flow 1: Client-Side Payment Confirmation (RECOMMENDED)

### **Step 1: Backend - Create Payment Intent**
```http
POST /api/payments/create-payment-intent
Authorization: Bearer {token}

{
    "amount": 25.99,
    "currency": "usd", 
    "student_id": 123,
    "class_ids": [456],
    "payment_type": "class_enrollment"
}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "client_secret": "pi_xxxxx_secret_xxxxx",
        "payment_intent_id": "pi_xxxxx",
        "payment_record_id": 1
    }
}
```

### **Step 2: Frontend - Collect Card & Confirm Payment**
```javascript
// Flutter/Mobile Code
import 'package:flutter_stripe/flutter_stripe.dart';

// Initialize Stripe
await Stripe.instance.initPaymentSheet(
  paymentSheetParameters: SetupPaymentSheetParameters(
    paymentIntentClientSecret: clientSecret,
    merchantDisplayName: 'Encore Academy',
    customerId: customerId,
    customerEphemeralKeySecret: ephemeralKeySecret,
  )
);

// Present payment sheet (user masukkan detail kartu disini)
await Stripe.instance.presentPaymentSheet();

// Atau manual card input
final paymentMethod = await Stripe.instance.createPaymentMethod(
  params: PaymentMethodParams.card(
    paymentMethodData: PaymentMethodData(
      billingDetails: BillingDetails(
        name: 'John Doe',
        email: 'john@example.com',
      ),
    ),
  ),
);

// Confirm payment dengan client secret
final result = await Stripe.instance.confirmPayment(
  paymentIntentClientSecret: clientSecret,
  data: PaymentMethodParams.card(
    paymentMethodData: PaymentMethodData()
  ),
);
```

### **Step 3: Webhook - Auto Update Database**
Ketika payment berhasil, Stripe otomatis kirim webhook ke `/api/payments/webhook` yang akan:
- Update payment status ke `succeeded`
- Extract payment method details (card brand, last 4, etc.)
- Auto-enroll student ke class
- Simpan semua details ke database

---

## 🔄 Flow 2: Payment Method Collection First

### **Step 1: Frontend - Create Customer & Collect Payment Method**
```javascript
// 1. Create customer di backend
const customer = await createCustomer({
    email: 'john@example.com',
    name: 'John Doe'
});

// 2. Create ephemeral key untuk secure client operations
const ephemeralKey = await createEphemeralKey({
    customer_id: customer.customer_id
});

// 3. Collect payment method dengan Stripe Elements
const {paymentMethod, error} = await stripe.createPaymentMethod({
  type: 'card',
  card: cardElement,
  billing_details: {
    name: 'John Doe',
    email: 'john@example.com',
  },
});

// 4. Save payment method ke customer (optional)
await stripe.paymentMethods.attach(paymentMethod.id, {
  customer: customer.customer_id,
});
```

### **Step 2: Backend - Create Payment Intent dengan Payment Method**
```json
POST /api/payments/create-payment-intent

{
    "amount": 25.99,
    "currency": "usd",
    "customer_id": "cus_xxxxx",
    "payment_method_id": "pm_xxxxx",  // dari step 1
    "student_id": 123,
    "class_ids": [456],
    "confirm": true  // langsung confirm payment
}
```

---

## 📱 Mobile Implementation Example (Flutter)

### **pubspec.yaml**
```yaml
dependencies:
  flutter_stripe: ^9.0.0
  http: ^0.13.5
```

### **Payment Service Class**
```dart
class StripePaymentService {
  static const String baseUrl = 'https://yourapi.com/api';
  
  // Step 1: Create payment intent
  Future<Map<String, dynamic>> createPaymentIntent({
    required double amount,
    required String currency,
    required int studentId,
    required List<int> classIds,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/payments/create-payment-intent'),
      headers: {
        'Authorization': 'Bearer $authToken',
        'Content-Type': 'application/json',
      },
      body: jsonEncode({
        'amount': amount,
        'currency': currency,
        'student_id': studentId,
        'class_ids': classIds,
        'payment_type': 'class_enrollment',
      }),
    );
    
    return jsonDecode(response.body);
  }
  
  // Step 2: Process payment
  Future<bool> processPayment({
    required String clientSecret,
    required String customerId,
    required String ephemeralKey,
  }) async {
    try {
      // Initialize payment sheet
      await Stripe.instance.initPaymentSheet(
        paymentSheetParameters: SetupPaymentSheetParameters(
          paymentIntentClientSecret: clientSecret,
          merchantDisplayName: 'Encore Academy',
          customerId: customerId,
          customerEphemeralKeySecret: ephemeralKey,
          applePay: const PaymentSheetApplePay(
            merchantCountryCode: 'US',
          ),
          googlePay: const PaymentSheetGooglePay(
            merchantCountryCode: 'US',
            testEnv: true,
          ),
        ),
      );
      
      // Present payment sheet
      await Stripe.instance.presentPaymentSheet();
      
      return true; // Payment successful
    } catch (e) {
      print('Payment failed: $e');
      return false;
    }
  }
  
  // Complete flow
  Future<bool> enrollToClass({
    required double amount,
    required int studentId,
    required List<int> classIds,
    required String customerId,
    required String ephemeralKey,
  }) async {
    try {
      // 1. Create payment intent
      final paymentIntent = await createPaymentIntent(
        amount: amount,
        currency: 'usd',
        studentId: studentId,
        classIds: classIds,
      );
      
      if (!paymentIntent['success']) {
        throw Exception('Failed to create payment intent');
      }
      
      // 2. Process payment
      final success = await processPayment(
        clientSecret: paymentIntent['data']['client_secret'],
        customerId: customerId,
        ephemeralKey: ephemeralKey,
      );
      
      return success;
    } catch (e) {
      print('Enrollment failed: $e');
      return false;
    }
  }
}
```

### **Usage in Flutter Widget**
```dart
class EnrollmentPage extends StatefulWidget {
  @override
  _EnrollmentPageState createState() => _EnrollmentPageState();
}

class _EnrollmentPageState extends State<EnrollmentPage> {
  final StripePaymentService _paymentService = StripePaymentService();
  bool _isLoading = false;
  
  Future<void> _enrollToClass() async {
    setState(() { _isLoading = true; });
    
    try {
      final success = await _paymentService.enrollToClass(
        amount: 25.99,
        studentId: widget.studentId,
        classIds: widget.selectedClassIds,
        customerId: widget.customerId,
        ephemeralKey: widget.ephemeralKey,
      );
      
      if (success) {
        // Show success message
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Enrollment successful!')),
        );
        // Navigate to success page
      } else {
        // Show error message
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Payment failed. Please try again.')),
        );
      }
    } finally {
      setState(() { _isLoading = false; });
    }
  }
  
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Class Enrollment')),
      body: Column(
        children: [
          // Class details UI
          ClassDetailsWidget(classes: widget.selectedClasses),
          
          // Payment button
          ElevatedButton(
            onPressed: _isLoading ? null : _enrollToClass,
            child: _isLoading 
                ? CircularProgressIndicator()
                : Text('Pay \$${widget.totalAmount}'),
          ),
        ],
      ),
    );
  }
}
```

---

## 🌐 Web Implementation Example (JavaScript)

### **HTML**
```html
<!DOCTYPE html>
<html>
<head>
    <script src="https://js.stripe.com/v3/"></script>
</head>
<body>
    <div id="card-element">
        <!-- Stripe Elements akan render card input disini -->
    </div>
    <button id="pay-button">Pay $25.99</button>
</body>
</html>
```

### **JavaScript**
```javascript
// Initialize Stripe
const stripe = Stripe('pk_test_your_publishable_key');
const elements = stripe.elements();

// Create card element
const cardElement = elements.create('card');
cardElement.mount('#card-element');

// Payment function
async function processPayment() {
    const payButton = document.getElementById('pay-button');
    payButton.disabled = true;
    
    try {
        // 1. Create payment intent
        const response = await fetch('/api/payments/create-payment-intent', {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${authToken}`,
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                amount: 25.99,
                currency: 'usd',
                student_id: 123,
                class_ids: [456],
                payment_type: 'class_enrollment'
            })
        });
        
        const paymentIntent = await response.json();
        
        if (!paymentIntent.success) {
            throw new Error('Failed to create payment intent');
        }
        
        // 2. Confirm payment dengan card details
        const {error} = await stripe.confirmCardPayment(
            paymentIntent.data.client_secret,
            {
                payment_method: {
                    card: cardElement,
                    billing_details: {
                        name: 'John Doe',
                        email: 'john@example.com'
                    }
                }
            }
        );
        
        if (error) {
            console.error('Payment failed:', error);
            alert('Payment failed: ' + error.message);
        } else {
            console.log('Payment succeeded!');
            alert('Payment successful! You are now enrolled.');
            // Redirect to success page
            window.location.href = '/enrollment-success';
        }
        
    } catch (error) {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    } finally {
        payButton.disabled = false;
    }
}

// Attach event listener
document.getElementById('pay-button').addEventListener('click', processPayment);
```

---

## 🔍 Data Flow Summary

```mermaid
graph TB
    A[User enters card details] --> B[Stripe Elements (Frontend)]
    B --> C[Create Payment Intent API]
    C --> D[Backend saves payment record]
    D --> E[Return client_secret]
    E --> F[Frontend confirms payment]
    F --> G[Stripe processes payment]
    G --> H[Stripe sends webhook]
    H --> I[Backend updates payment + extracts card details]
    I --> J[Auto-enroll student]
    J --> K[Payment complete with card tracking]
```

## ✅ **Key Points:**

1. **🔒 Security**: Card details hanya ditangani Stripe Elements, tidak pernah ke server kita
2. **📱 Client-Side**: User input card di frontend menggunakan Stripe SDK
3. **🎯 Payment Intent**: Backend create payment intent tanpa card details
4. **🔄 Confirmation**: Frontend confirm payment dengan client secret + card
5. **📊 Tracking**: Webhook otomatis extract & simpan card details setelah payment sukses
6. **🏦 PCI Compliance**: Stripe handle semua PCI requirements

Dengan flow ini, kita bisa track payment method details tanpa pernah menyentuh sensitive card data! 🎉
