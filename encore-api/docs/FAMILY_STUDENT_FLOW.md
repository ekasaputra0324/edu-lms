# Family → Student → Enrollment Flow

## 🏗️ Database Structure

```
users table
├── id (primary key)
├── name
├── email
└── (no family_id column!)

families table
├── id (primary key)
├── user_id (foreign key → users.id)  ← ONE family per user
├── guardians_name
└── ...

students table
├── id (primary key)
├── family_id (foreign key → families.id)  ← MANY students per family
├── first_name
└── ...

enrolls table
├── id (primary key)
├── student_id (foreign key → students.id)  ← ONE enrollment per student per class
├── class_id
├── is_trial
└── ...

enrollment_payments table
├── id (primary key)
├── enrollment_id (foreign key → enrolls.id)
├── status (pending, paid, overdue, cancelled)
└── ...
```

## 🔗 Model Relationships

```php
// User Model
User hasOne Family              // Family.user_id → User.id
User hasManyThrough Student     // Through Family

// Family Model
Family belongsTo User           // Family.user_id → User.id
Family hasMany Student          // Student.family_id → Family.id

// Student Model
Student belongsTo Family        // Student.family_id → Family.id
Student hasMany Enroll          // Enroll.student_id → Student.id

// Enroll Model
Enroll belongsTo Student        // Enroll.student_id → Student.id
Enroll hasMany EnrollmentPayment
```

## 🔐 Authorization Logic

### ✅ CORRECT Way to Check Ownership:

```php
$user = Auth::user();

// Step 1: Check if user has a family
if (!$user->family) {
    return error('User does not belong to a family');
}

// Step 2: Get family ID
$familyId = $user->family->id;  // ✅ CORRECT

// Step 3: Check if student belongs to this family
if ($student->family_id !== $familyId) {
    return error('Unauthorized');
}

// Or check enrollment ownership
if ($enrollment->student->family_id !== $familyId) {
    return error('Unauthorized');
}
```

### ❌ WRONG Way (Bug yang sudah diperbaiki):

```php
$user = Auth::user();

// WRONG! users table tidak punya family_id column
$familyId = $user->family_id;  // ❌ Returns null atau error!

if ($student->family_id !== $user->family_id) {  // ❌ WRONG
    return error('Unauthorized');
}
```

## 📱 API Flow Examples

### Example 1: Family with Multiple Students - Trial Enrollment

**Scenario:**
- Family "Smith" (family_id = 10) has 2 students:
  - Student A (id = 101, name = "John Smith")
  - Student B (id = 102, name = "Jane Smith")
- Family wants Student A to trial Piano class

**API Calls:**

```bash
# 1. Parent login (gets JWT token)
POST /api/login
Body: {
  "email": "parent@smith.com",
  "password": "password"
}
Response: {
  "token": "eyJ0eXAi...",
  "user": {
    "id": "uuid-123",
    "name": "Parent Smith",
    "email": "parent@smith.com",
    "family": {
      "id": 10,
      "guardians_name": "Mr. & Mrs. Smith"
    }
  }
}

# 2. Get available trial schedules for Piano class (class_id = 5)
GET /api/family/classes/5/trial-schedules
Headers: Authorization: Bearer eyJ0eXAi...
Response: {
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
        "end_time": "11:00"
      }
    ]
  }
}

# 3. Enroll Student A for trial
POST /api/family/classes/5/trial-enroll
Headers: Authorization: Bearer eyJ0eXAi...
Body: {
  "student_id": 101,      ← MUST specify which student!
  "schedule_id": 201
}

# Behind the scenes authorization:
# - Get user from token → user_id = uuid-123
# - Get user.family → family_id = 10
# - Check if student_id 101 belongs to family_id 10 ✅
# - If student 101 has different family_id → Return 403 Unauthorized

Response: {
  "success": true,
  "message": "Trial enrollment successful",
  "data": {
    "enrollment_id": 501,
    "trial_status": "active",
    "schedule": {
      "date": "2025-10-15",
      "time": "10:00 - 11:00"
    }
  }
}

# 4. Later, family wants to enroll Student B (different student!) for trial too
POST /api/family/classes/5/trial-enroll
Headers: Authorization: Bearer eyJ0eXAi...
Body: {
  "student_id": 102,      ← Different student!
  "schedule_id": 202
}
Response: {
  "success": true,
  "enrollment_id": 502    ← New enrollment for Student B
}
```

### Example 2: Get Pending Payments for Entire Family

```bash
# Get all pending payments for family's students
GET /api/enrollment-payments/pending
Headers: Authorization: Bearer eyJ0eXAi...

# Behind the scenes:
# - Get user from token
# - Get family_id from user.family.id (family_id = 10)
# - Get all student IDs where family_id = 10 → [101, 102]
# - Get all enrollment_payments for these students

Response: {
  "success": true,
  "data": {
    "payments": [
      {
        "id": 1,
        "amount": 150.00,
        "due_date": "2025-11-01",
        "student": {
          "id": 101,
          "name": "John Smith"    ← Student A
        },
        "class": {
          "id": 5,
          "name": "Piano Beginner"
        }
      },
      {
        "id": 2,
        "amount": 200.00,
        "due_date": "2025-11-01",
        "student": {
          "id": 102,
          "name": "Jane Smith"    ← Student B
        },
        "class": {
          "id": 8,
          "name": "Guitar Intermediate"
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

### Example 3: Security - Prevent Unauthorized Access

```bash
# Family A (family_id = 10) tries to access Student from Family B (student_id = 999)
POST /api/family/classes/5/trial-enroll
Headers: Authorization: Bearer {family_a_token}
Body: {
  "student_id": 999,      ← This student belongs to different family!
  "schedule_id": 201
}

# Behind the scenes:
# - Get user from token → family_id = 10
# - Load student 999 → student.family_id = 20 (different family!)
# - Authorization check: 999's family_id (20) !== user's family_id (10)
# - Return 403 Unauthorized ❌

Response: {
  "success": false,
  "message": "Unauthorized"
}
```

## 🎯 Key Points

1. **Student ID is REQUIRED** for trial enrollment because:
   - One family can have multiple students
   - Each student can trial/enroll separately
   - Authorization happens at student level

2. **Enrollment ID implies Student** for other endpoints:
   - `/api/family/enrollments/{enrollment_id}/convert-trial`
   - `/api/family/enrollments/{enrollment_id}/trial-status`
   - `/api/enrollment-payments/{enrollment_payment_id}/...`

   These use enrollment_id because:
   - Enrollment already belongs to specific student
   - System checks: enrollment → student → family_id matches user's family

3. **Authorization Chain:**
   ```
   User (logged in)
     → Has ONE Family (user.family.id)
       → Has MANY Students (student.family_id)
         → Has MANY Enrollments (enrollment.student_id)
           → Has MANY Enrollment Payments
   ```

4. **Why Not PUT student_id in Every Endpoint?**
   - For trial-enroll: YES, need student_id (choosing which student to enroll)
   - For convert-trial: NO, enrollment already has student
   - For payment endpoints: NO, enrollment_payment → enrollment → student

   This is standard REST API design - use the most specific ID available.

## 🛠️ Implementation Details

All authorization checks now correctly use:

```php
// ✅ CORRECT implementation in all controllers
if (!$user->family) {
    return response()->json([
        'success' => false,
        'message' => 'User does not belong to a family',
    ], 400);
}

if ($student->family_id !== $user->family->id) {
    return response()->json([
        'success' => false,
        'message' => 'Unauthorized',
    ], 403);
}
```

**Fixed in these files:**
- ✅ `app/Http/Controllers/TrialEnrollmentController.php` (3 methods)
- ✅ `app/Http/Controllers/EnrollmentPaymentController.php` (5 methods)

## 📊 Summary Table

| Endpoint | student_id | enrollment_id | Why |
|----------|-----------|---------------|-----|
| **Trial Schedules** | ❌ | ❌ | Public info per class |
| **Trial Enroll** | ✅ Required | ❌ | Create new enrollment, need to specify which student |
| **Convert Trial** | ❌ | ✅ Required | Already have enrollment → already know student |
| **Trial Status** | ❌ | ✅ Required | Already have enrollment → already know student |
| **Pending Payments** | ❌ | ❌ | Get all for family's students |
| **Overdue Payments** | ❌ | ❌ | Get all for family's students |
| **Payment Details** | ❌ | Via payment_id | Payment → enrollment → student |
| **Pay** | ❌ | Via payment_id | Payment → enrollment → student |
| **Link Payment** | ❌ | Via payment_id | Payment → enrollment → student |

---

**Last Updated:** 2025-10-11
**Status:** ✅ All authorization bugs fixed
